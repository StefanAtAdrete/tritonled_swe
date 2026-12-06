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
    -d '{"script":"const cards=[...document.querySelectorAll(\".article-card\")]; const images=[...document.querySelectorAll(\".article-card__media img\")]; return {cards:cards.length, familyCards:document.querySelectorAll(\".article-card.triton-family-card.card\").length, cardBodies:document.querySelectorAll(\".article-card .card-body\").length, tags:[...document.querySelectorAll(\".article-card__tags .badge\")].map(tag=>tag.textContent.trim()), readMore:document.querySelectorAll(\".article-card__more.btn.btn-outline-primary\").length, images:images.length, imagesLoaded:images.every(img=>img.complete&&img.naturalWidth>0), imageDetails:images.map(img=>({src:img.currentSrc||img.src,width:img.naturalWidth,complete:img.complete})), overflow:document.documentElement.scrollWidth>window.innerWidth, columns:getComputedStyle(document.querySelector(\".view-articles .view-content\")).gridTemplateColumns, titles:cards.map(card=>card.querySelector(\".article-card__title\")?.textContent.trim()), title:document.title};","args":[]}' \
    "${selenium_url}/session/${session_id}/execute/sync" | jq -c '.value'
}

set_viewport 390 844
navigate "${site_url}/artiklar"
printf 'mobile='
page_result

set_viewport 1440 1000
navigate "${site_url}/artiklar"
printf 'desktop='
page_result

