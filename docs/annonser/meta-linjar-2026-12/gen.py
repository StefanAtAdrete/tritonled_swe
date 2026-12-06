import subprocess, pathlib
here = pathlib.Path(__file__).parent
chrome = "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
ads = {
 "1-direkt":     ("foto-lager.jpg", "center 35%", "Köp linjärt direkt.<br>Inte ur grossistens katalog."),
 "2-egna":       ("foto-hoglager.jpg", "center 30%", "Egna armaturer.<br>Byggda för att sitta kvar."),
 "3-dialux":     ("foto-idrottshall.jpg", "center 40%", "Skicka ritningen.<br>Få DIALux och offert tillbaka."),
 "4-montage":    ("foto-lager.jpg", "center 15%", "Upp till 60 meter ljuslinje.<br>Utan verktyg."),
 "5-plast":      ("foto-hoglager.jpg", "center 60%", "Samma plastarmatur<br>som i alla andra offerter?"),
}
sizes = {"1x1":(1080,1080),"4x5":(1080,1350),"9x16":(1080,1920)}
for a,(img,pos,head) in ads.items():
  for s,(w,h) in sizes.items():
    bottom = 340 if s=="9x16" else 90
    hs = 76 if s=="1x1" else 86
    html=f"""<!DOCTYPE html><html><head><meta charset=utf-8><style>
*{{margin:0;box-sizing:border-box}}body{{width:{w}px;height:{h}px;font-family:-apple-system,'Helvetica Neue',Arial,sans-serif;color:#fff;overflow:hidden;position:relative;background:#111 url({img}) {pos}/cover}}
.shade{{position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.35) 0%,rgba(0,0,0,0) 16%,rgba(0,0,0,0) 45%,rgba(10,10,10,.88) 78%,#0d0d0d 100%)}}
.brand{{position:absolute;top:60px;left:64px;font-size:38px;font-weight:700;text-shadow:0 2px 8px rgba(0,0,0,.6)}}
h1{{position:absolute;left:64px;right:64px;bottom:{bottom}px;font-size:{hs}px;line-height:1.06;font-weight:700;letter-spacing:-.01em;text-shadow:0 2px 12px rgba(0,0,0,.5)}}
</style></head><body><div class=shade></div><div class=brand>TritonLED</div><h1>{head}</h1></body></html>"""
    f=here/f"{a}-{s}.html"; f.write_text(html)
    subprocess.run([chrome,"--headless=new","--hide-scrollbars",f"--window-size={w},{h}","--force-device-scale-factor=1",f"--screenshot={here}/{a}-{s}.png",f.as_uri()],capture_output=True)
    f.unlink()
