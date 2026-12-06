#!/usr/bin/env bash

set -euo pipefail

selenium_url="http://chrome:4444"
site_url="${1:-http://web}"
session_payload='{"capabilities":{"alwaysMatch":{"browserName":"chrome","goog:chromeOptions":{"args":["--headless=new","--no-sandbox"]}}}}'
session_id="$(curl -fsS -X POST -H 'Content-Type: application/json' -d "${session_payload}" "${selenium_url}/session" | jq -r '.value.sessionId')"

cleanup() {
  curl -fsS -X DELETE "${selenium_url}/session/${session_id}" >/dev/null
}
trap cleanup EXIT

navigate() {
  curl -fsS -X POST -H 'Content-Type: application/json' \
    -d "{\"url\":\"$1\"}" \
    "${selenium_url}/session/${session_id}/url" >/dev/null
}

set_viewport() {
  curl -fsS -X POST -H 'Content-Type: application/json' \
    -d "{\"width\":$1,\"height\":$2}" \
    "${selenium_url}/session/${session_id}/window/rect" >/dev/null
}

page_result() {
  curl -fsS -X POST -H 'Content-Type: application/json' \
    -d '{"script":"const img=document.querySelector(\".max-landing__hero-image\"); const links=[...document.querySelectorAll(\".max-landing a\")].map(a=>a.href); const displayedRatio=img.clientWidth/img.clientHeight; const naturalRatio=img.naturalWidth/img.naturalHeight; return {h1:document.querySelectorAll(\".max-landing h1\").length, overflow:document.documentElement.scrollWidth>window.innerWidth, imageLoaded:!!img&&img.complete&&img.naturalWidth>0, imageLandscape:displayedRatio>1.5, imageCropped:Math.abs(displayedRatio-naturalRatio)>.02, caseLinks:document.querySelectorAll(\".max-landing__case a\").length, projectCtas:links.filter(x=>x.includes(\"/form/project-estimate\")).length, christer:links.filter(x=>x===\"tel:+46733863025\").length, laurits:links.filter(x=>x===\"tel:+46703314976\").length, product:links.some(x=>x.includes(\"/produkt/triton-max\")), heroColumns:getComputedStyle(document.querySelector(\".max-landing__hero-grid\")).gridTemplateColumns, title:document.title};","args":[]}' \
    "${selenium_url}/session/${session_id}/execute/sync" | jq -c '.value'
}

set_viewport 390 844
navigate "${site_url}/max-for-elektriker"
printf 'mobile='
page_result

set_viewport 1440 1000
navigate "${site_url}/max-for-elektriker"
printf 'desktop='
page_result

navigate "${site_url}/form/project-estimate?product_context=Triton%20MAX&source_context=meta-max-landing"
form_result="$(curl -fsS -X POST -H 'Content-Type: application/json' \
  -d '{"script":"const product=document.querySelector(\"input[name=product_context]\"); const source=document.querySelector(\"input[name=source_context]\"); return {product:product&&product.value, source:source&&source.value, required:document.querySelectorAll(\"[required]\").length, title:document.title};","args":[]}' \
  "${selenium_url}/session/${session_id}/execute/sync" | jq -c '.value')"
printf 'form=%s\n' "${form_result}"

