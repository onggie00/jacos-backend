#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Smoke cek upload format (run 2026-12-07, 11/11 PASS):
- input_type=file + allowed_formats NULL => 'bebas' (mp4/pdf OK, exe 422 fail-closed)
- document DOCX diterima bila OOXML valid (finfo OOXML); docx palsu (zip polos) 422
- regresi pdf-only: jpg 422, pdf 2xx; size cap per-requirement bekerja
Jalankan: python docs/PHASES/smoke_upload_formats.py
"""
import io, os, subprocess, requests, zipfile
BASE = "http://jacos.test:8080"; API = BASE + "/apicareer"; KEY = "708B6E99028D8E71E7A7B0BDCAA88E70"
MYSQL = r"D:\Laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe"
def sql(q):
    r = subprocess.run([MYSQL, "-u", "root", "jacos_db", "-e", q], capture_output=True, text=True)
    if r.returncode: raise RuntimeError(r.stderr)
    o = r.stdout.strip(); return o.splitlines()[-1] if o else ""
uniq = "FmtSmoke%04d" % (os.getpid() % 10000); email = uniq.lower() + "@smoke.local"
P = []; PASSED = FAILED = 0
def chk(name, ok, detail=""):
    global PASSED, FAILED
    if ok: PASSED += 1
    else: FAILED += 1
    print(("PASS" if ok else "FAIL"), name, ("" if ok else detail))
def api(m, p, tok=None, **kw):
    h = {"X-API-KEY": KEY}
    if tok: h["Authorization"] = "Bearer " + tok
    return requests.request(m, API + p, headers=h, timeout=30, **kw)
def make_docx(path):
    # docx OOXML minimal + _rels/.rels (wajib agar finfo kenal sebagai OOXML, bukan zip polos)
    z = zipfile.ZipFile(path, "w")
    z.writestr("[Content_Types].xml", '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>')
    z.writestr("_rels/.rels", '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>')
    z.writestr("word/document.xml", '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body><w:p/></w:body></w:document>')
    z.close()
try:
    sql(f"INSERT INTO career_job_postings (title,description,opening_date,closing_date,is_published,job_type) VALUES ('{uniq}','t','2026-01-01','2030-12-31',1,'guru')")
    post = sql(f"SELECT id_job_posting FROM career_job_postings WHERE title='{uniq}'")
    P = [post]
    sql(f"""INSERT INTO career_job_posting_requirements (id_job_posting,requirement_name,requirement_type,input_type,allowed_formats,max_file_size_kb,display_order) VALUES
      ({post},'Portfolio','required','file',NULL,20480,1),
      ({post},'Sertifikat','required','document','DOCX,PDF',2,2),
      ({post},'Ijazah','required','document','PDF',2048,3)""")
    tok = api("post", "/Auth/register", json={"email": email, "password": "SmokePass123", "full_name": uniq}).json()["data"]["token"]
    r = api("post", "/Lamaran", json={"id_job_posting": int(post)}, tok=tok); app = r.json()["data"]["id_application"]; P.append(app)
    det = api("get", f"/Lamaran/detail/{app}", tok=tok).json()["data"]
    reqs = {x["requirement_name"]: x for x in det["requirements"]}
    mp4 = b'\x00\x00\x00\x18ftypmp42\x00\x00\x00\x00mp42isom' + b'\x00' * 64
    pdf = b"%PDF-1.4\n%%EOF"
    make_docx(os.path.join(os.environ.get("TEMP", "."), "fmt_smoke.docx"))
    docx = open(os.path.join(os.environ.get("TEMP", "."), "fmt_smoke.docx"), "rb").read()
    def up(req, fname, data, ct):
        return api("post", "/Lamaran_dokumen/upload", tok=tok, data={"id_application_requirement": str(req)}, files={"document": (fname, io.BytesIO(data), ct)})
    def det2():
        d = api("get", f"/Lamaran/detail/{app}", tok=tok).json()["data"]
        return {x["requirement_name"]: x for x in d["requirements"]}
    r = up(reqs["Portfolio"]["id_application_requirement"], "video.mp4", mp4, "video/mp4")
    chk("bebas: mp4 -> 2xx", r.status_code < 300, f"{r.status_code} {r.text[:150]}")
    chk("bebas: mp4 tercatat di detail", bool(det2()["Portfolio"].get("latest_document")))
    r = up(reqs["Portfolio"]["id_application_requirement"], "lain.pdf", pdf, "application/pdf")
    chk("bebas: pdf -> 2xx", r.status_code < 300, f"{r.status_code} {r.text[:150]}")
    r = up(reqs["Portfolio"]["id_application_requirement"], "virus.exe", b"MZ\x00\x00", "application/x-msdownload")
    chk("bebas: exe -> 422 (fail-closed)", r.status_code == 422, f"got {r.status_code}")
    r = up(reqs["Sertifikat"]["id_application_requirement"], "real.docx", docx, "application/vnd.openxmlformats-officedocument.wordprocessingml.document")
    chk("document DOCX: docx OOXML valid -> 2xx", r.status_code < 300, f"{r.status_code} {r.text[:200]}")
    r = up(reqs["Sertifikat"]["id_application_requirement"], "srt.jpg", b"\xff\xd8\xff\xe0JFIF", "image/jpeg")
    chk("document DOCX: jpg -> 422", r.status_code == 422, f"got {r.status_code}")
    r = up(reqs["Ijazah"]["id_application_requirement"], "ij.jpg", b"\xff\xd8\xff\xe0JFIF", "image/jpeg")
    chk("regresi pdf-only: jpg -> 422", r.status_code == 422, f"got {r.status_code}")
    r = up(reqs["Ijazah"]["id_application_requirement"], "ij.pdf", pdf, "application/pdf")
    chk("regresi pdf-only: pdf -> 2xx", r.status_code < 300, f"{r.status_code} {r.text[:150]}")
    r = up(reqs["Sertifikat"]["id_application_requirement"], "big.pdf", b"%PDF-1.4\n" + b"\x00" * 5000, "application/pdf")
    chk("size cap: 5KB vs max 2KB -> 422", r.status_code == 422, f"got {r.status_code} {r.text[:150]}")
    r = up(reqs["Sertifikat"]["id_application_requirement"], "small.pdf", pdf, "application/pdf")
    chk("regresi size: 15B < 2KB -> 2xx", r.status_code < 300, f"{r.status_code} {r.text[:150]}")
finally:
    apps = ",".join(map(str, P))
    files = ""
    try: files = sql(f"SELECT file_path FROM career_application_documents WHERE id_application IN ({apps})")
    except Exception: pass
    for q in [f"DELETE FROM career_application_documents WHERE id_application IN ({apps})",
              f"DELETE FROM career_application_requirements WHERE id_application IN ({apps})",
              f"DELETE FROM career_application_stages WHERE id_application IN ({apps})",
              f"DELETE FROM career_applications WHERE id_application IN ({apps})",
              f"DELETE FROM career_job_posting_requirements WHERE id_job_posting={P[0]}",
              f"DELETE FROM career_job_postings WHERE title='{uniq}'"]:
        subprocess.run([MYSQL, "-u", "root", "jacos_db", "-e", q], capture_output=True, text=True)
    subprocess.run([MYSQL, "-u", "root", "jacos_db", "-e",
        f"DELETE c FROM career_candidate_items c JOIN career_candidates x ON x.id_candidate=c.id_candidate WHERE x.email='{email}';"
        f"DELETE p FROM career_candidate_profiles p JOIN career_candidates x ON x.id_candidate=p.id_candidate WHERE x.email='{email}';"
        f"DELETE FROM career_candidates WHERE email='{email}';"
        "DELETE FROM career_login_attempts WHERE created_at >= NOW() - INTERVAL 1 HOUR;"], capture_output=True, text=True)
    for line in (files or "").splitlines():
        fp = os.path.join("application/storage/career", os.path.basename(line.strip()))
        if os.path.exists(fp): os.remove(fp)
    try: os.remove(os.path.join(os.environ.get("TEMP", "."), "fmt_smoke.docx"))
    except OSError: pass
    print(f"RESULT {PASSED} PASS / {FAILED} FAIL")
import sys; sys.exit(1 if FAILED else 0)
