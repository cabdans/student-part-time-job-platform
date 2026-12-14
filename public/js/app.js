/* Student Part-Time Job Platform — interaksi ringan di sisi klien.
   Semua data & validasi utama ada di server (Laravel); skrip ini hanya untuk kenyamanan: modal, tab, OTP, pratinjau, dll. */
(function () {
  "use strict";
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const icons = () => { try { window.lucide && window.lucide.createIcons(); } catch (e) {} };
  const esc = (s) => String(s ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

  /* ---------- Navigasi ---------- */
  function initNav() {
    const nt = $(".navbar__toggle");
    if (nt) nt.addEventListener("click", () => { const m = $(".navbar__menu"); const open = m.classList.toggle("is-open"); nt.setAttribute("aria-expanded", String(open)); });
    const st = $(".topbar__toggle");
    if (st) st.addEventListener("click", () => {
      const sb = $(".sidebar"); sb.classList.add("is-open");
      const scrim = document.createElement("div"); scrim.className = "sidebar-scrim"; document.body.append(scrim);
      scrim.addEventListener("click", () => { sb.classList.remove("is-open"); scrim.remove(); });
    });
    const fo = $(".filter-open");
    if (fo) fo.addEventListener("click", () => { const p = $(".filter-panel"); const open = p.classList.toggle("is-open"); fo.setAttribute("aria-expanded", String(open)); });
    $$("[data-autosubmit]").forEach((el) => el.addEventListener("change", () => el.form && el.form.submit()));
    $$("tr[data-href]").forEach((tr) => {
      tr.addEventListener("click", (e) => { if (!e.target.closest("a,button")) location.href = tr.dataset.href; });
      tr.addEventListener("keydown", (e) => { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); location.href = tr.dataset.href; } });
    });
  }

  /* ---------- Modal & drawer ---------- */
  function buka(d) { if (!d) return; try { d.showModal(); } catch (e) { d.setAttribute("open", ""); } icons(); }
  function initDialog() {
    document.addEventListener("click", (e) => {
      const o = e.target.closest("[data-open]");
      if (o) {
        e.preventDefault();
        const d = document.getElementById(o.dataset.open);
        if (!d) return;
        const f = $("form[data-dynamic-action]", d);
        if (f && o.dataset.action) f.action = o.dataset.action;
        const t = $("[data-teks-dinamis]", d);
        if (t && o.dataset.teks) t.textContent = o.dataset.teks;
        buka(d);
      }
      const c = e.target.closest("[data-close]");
      if (c) { e.preventDefault(); const d = c.closest("dialog"); d && d.close(); }
    });
    $$("dialog").forEach((d) => {
      d.addEventListener("click", (e) => { if (e.target === d) d.close(); });
      if (d.dataset.closeHref) d.addEventListener("close", () => { if (!document.querySelector("dialog.modal[open]")) location.href = d.dataset.closeHref; });
    });
    $$("dialog[data-auto-open]").forEach(buka);
  }

  /* ---------- Tab penyaring baris tabel ---------- */
  function initTabs() {
    $$("[data-tabs]").forEach((tabs) => {
      const target = $(tabs.dataset.tabs);
      const btns = $$(".tab", tabs);
      const terapkan = (val) => {
        btns.forEach((b) => b.setAttribute("aria-selected", String(b.dataset.filter === val)));
        if (!target) return;
        let tampil = 0;
        $$("[data-row-status]", target).forEach((r) => { const ok = val === "semua" || r.dataset.rowStatus === val; r.hidden = !ok; if (ok) tampil++; });
        $$("[data-row-sub]", target).forEach((r) => { const p = target.querySelector(`[data-row-id="${r.dataset.rowSub}"]`); r.hidden = !p || p.hidden; });
        const kosong = tabs.dataset.empty ? $(tabs.dataset.empty) : null;
        if (kosong) {
          kosong.hidden = tampil > 0; target.hidden = tampil === 0;
          const l = $("[data-empty-label]", kosong); if (l) l.textContent = btns.find((b) => b.dataset.filter === val)?.dataset.label || "";
        }
      };
      btns.forEach((b) => b.addEventListener("click", () => terapkan(b.dataset.filter)));
      terapkan((btns.find((b) => b.getAttribute("aria-selected") === "true") || btns[0]).dataset.filter);
    });
  }

  /* ---------- Formulir umum ---------- */
  function initForms() {
    $$("[data-counter]").forEach((ta) => {
      const out = document.createElement("div"); out.className = "field__counter"; ta.after(out);
      const upd = () => { out.textContent = `${ta.value.length.toLocaleString("id-ID")}/${Number(ta.maxLength).toLocaleString("id-ID")} karakter`; };
      ta.addEventListener("input", upd); upd();
    });
    $$(".dropzone").forEach((dz) => {
      const input = $("input[type=file]", dz); const out = dz.parentElement.querySelector(".dropzone__out");
      const tampil = () => {
        if (!out) return;
        if (!input.files.length) { out.innerHTML = ""; return; }
        const f = input.files[0]; const besar = f.size > 2 * 1024 * 1024;
        out.innerHTML = `<div class="dropzone__file"><i data-lucide="${besar ? "circle-alert" : "file-text"}"></i><div style="flex:1;min-width:0"><div class="cell-title" style="overflow-wrap:anywhere">${esc(f.name)}</div><div class="xs ${besar ? "" : "muted"}" style="${besar ? "color:var(--color-error-700);font-weight:600" : ""}">${besar ? "Ukuran file maksimal 2 MB." : (f.size / 1024).toFixed(0) + " KB"}</div></div><button type="button" class="btn btn--ghost btn--icon" aria-label="Hapus file"><i data-lucide="x"></i></button></div>`;
        icons();
        $("button", out).addEventListener("click", () => { input.value = ""; tampil(); });
      };
      input.addEventListener("change", tampil);
      ["dragenter", "dragover"].forEach((ev) => dz.addEventListener(ev, () => dz.classList.add("is-over")));
      ["dragleave", "drop"].forEach((ev) => dz.addEventListener(ev, () => dz.classList.remove("is-over")));
    });
    $$("[data-slot-aksi]").forEach((b) => b.addEventListener("click", () => {
      const g = $(b.dataset.target); if (!g) return;
      $$("input[type=checkbox]", g).forEach((i) => {
        if (b.dataset.slotAksi === "kosongkan") i.checked = false;
        else if (/^(sabtu|minggu)-/.test(i.value)) i.checked = true;
      });
    }));
    const sumber = $("[data-domain-src]");
    if (sumber) {
      const peta = JSON.parse(sumber.dataset.domainSrc || "{}");
      const email = $("[data-domain-hint]");
      const hint = email?.closest(".field")?.querySelector(".field__hint");
      const upd = () => {
        const d = [].concat(peta[sumber.value] || []);
        if (hint) hint.textContent = d.length ? `Gunakan email kampus berakhiran @${d.join(" / @")}. Subdomain kampus juga diterima.` : "Gunakan email kampus. Email pribadi tidak diterima.";
        if (email) email.placeholder = d.length ? `nama@${d[0]}` : "nama@kampus.ac.id";
      };
      sumber.addEventListener("change", upd); upd();
    }
    const reg = $("[data-employer-reg]");
    if (reg) {
      const usaha = $("#f-nama_usaha", reg);
      const sync = () => { const per = $("input[name=tipe]:checked", reg)?.value === "perorangan"; const h = usaha.closest(".field").querySelector(".field__hint"); if (h) h.textContent = per ? "Opsional untuk Perorangan." : "Wajib untuk UMKM, Startup, dan Perusahaan."; };
      $$("input[name=tipe]", reg).forEach((r) => r.addEventListener("change", sync)); sync();
    }
    const ringkas = $("#ringkasan-galat");
    if (ringkas) { ringkas.focus(); $$("a[href^='#f-']", ringkas).forEach((a) => a.addEventListener("click", (e) => { e.preventDefault(); const el = $(a.getAttribute("href")); if (el) { el.scrollIntoView({ block: "center" }); el.focus({ preventScroll: true }); } })); }
    else { const err = $(".field.is-error"); if (err) err.scrollIntoView({ block: "center" }); }
  }

  /* ---------- Kode verifikasi (OTP) ---------- */
  function initOtp() {
    const form = $("[data-otp-form]"); if (!form) return;
    const inputs = $$(".otp input", form); const hidden = $("input[name=kode]", form); const btn = $("[data-otp-submit]", form);
    const upd = () => { hidden.value = inputs.map((i) => i.value).join(""); if (!inputs[0].disabled) btn.disabled = hidden.value.length !== 6; };
    inputs.forEach((inp, i) => {
      inp.addEventListener("input", () => { inp.value = inp.value.replace(/\D/g, "").slice(-1); if (inp.value && inputs[i + 1]) inputs[i + 1].focus(); upd(); });
      inp.addEventListener("keydown", (e) => { if (e.key === "Backspace" && !inp.value && inputs[i - 1]) inputs[i - 1].focus(); });
      inp.addEventListener("paste", (e) => { const t = (e.clipboardData.getData("text") || "").replace(/\D/g, "").slice(0, 6); if (t) { e.preventDefault(); t.split("").forEach((c, j) => { if (inputs[j]) inputs[j].value = c; }); upd(); (inputs[t.length] || inputs[5]).focus(); } });
    });
    upd(); if (!inputs[0].disabled) inputs[0].focus();
    $$("[data-countdown]").forEach((b) => {
      let left = Number(b.dataset.countdown || 0); const label = b.textContent;
      const tick = () => { if (left > 0) { b.disabled = true; b.textContent = `${label} (${left} dtk)`; left--; } else { b.disabled = false; b.textContent = label; clearInterval(t); } };
      const t = setInterval(tick, 1000); tick();
    });
  }

  /* ---------- EMP-04 Formulir lowongan ---------- */
  function initLowongan() {
    const f = $("[data-lowongan-form]"); if (!f) return;
    const HARI = { senin: "Sen", selasa: "Sel", rabu: "Rab", kamis: "Kam", jumat: "Jum", sabtu: "Sab", minggu: "Min" };
    const SLOT = { pagi: ["Pagi", "07.00–11.00"], siang: ["Siang", "11.00–15.00"], sore: ["Sore", "15.00–19.00"], malam: ["Malam", "19.00–22.00"] };
    const JENIS = { part_time: "Part-time", freelance_proyek: "Freelance-proyek" };
    const SISTEM = { onsite: "On-site", hybrid: "Hybrid", remote: "Remote" };
    const rp = (n) => "Rp" + Number(n).toLocaleString("id-ID");
    const val = (n) => (f.elements[n] ? f.elements[n].value.trim() : "");
    const flex = $("#f-jadwal_fleksibel");
    const jadwalTeks = (keys) => {
      if (flex.checked) return "Jadwal fleksibel";
      if (!keys.length) return "Belum ada jadwal";
      const per = {}; keys.forEach((k) => { const [h, s] = k.split("-"); (per[h] = per[h] || []).push(s); });
      const grup = {}; Object.keys(HARI).forEach((h) => { if (per[h]) { const k = Object.keys(SLOT).filter((s) => per[h].includes(s)).join("+"); (grup[k] = grup[k] || []).push(h); } });
      return Object.entries(grup).map(([k, hs]) => { const s = k.split("+"); return `${hs.map((h) => HARI[h]).join(", ")} · ${s.map((x) => SLOT[x][0]).join(" + ")}${s.length === 1 ? " " + SLOT[s[0]][1] : ""}`; }).join("; ") + " WIB";
    };
    const tglPendek = (v) => { if (!v) return "—"; const d = new Date(v + "T00:00:00"); return d.toLocaleDateString("id-ID", { day: "numeric", month: "short", year: "numeric" }); };
    const pratinjau = () => {
      const jenis = $("input[name=jenis_kerja]:checked", f)?.value, sistem = $("input[name=sistem_kerja]:checked", f)?.value;
      const keys = $$("input[name='jadwal[]']:checked", f).map((i) => i.value);
      const alamat = val("alamat_kerja"); const area = alamat.includes(",") ? alamat.split(",")[1].trim() : "";
      const lokasi = sistem === "remote" ? "Remote" : (val("kota") || "Kota") + (area ? " · " + area : "");
      const gmin = val("gaji_min"), gmax = val("gaji_maks"), sat = val("satuan_gaji");
      const gaji = gmin ? `${rp(gmin)}${gmax ? "–" + rp(gmax) : ""}/${sat}` : "Rp—";
      const ok = f.dataset.terverifikasi === "1";
      $("#lw-preview").innerHTML = `<article class="job-card"><div class="badges"><span class="badge badge--${ok ? "success" : "warning"}"><i data-lucide="${ok ? "badge-check" : "clock"}"></i>${ok ? "Employer terverifikasi" : "Employer belum terverifikasi"}</span></div>
        <h3 class="job-card__title">${esc(val("posisi") || "Posisi lowongan")}</h3><p class="job-card__employer">${esc(f.dataset.employer)}</p>
        <ul class="job-card__meta"><li><i data-lucide="briefcase"></i>${JENIS[jenis] || "—"} · ${SISTEM[sistem] || "—"}</li><li><i data-lucide="map-pin"></i>${esc(lokasi)}</li>
        <li><i data-lucide="calendar-clock"></i>${esc(jadwalTeks(keys))}</li><li><i data-lucide="hourglass"></i>${esc(val("durasi_nilai") || "–")} ${esc(val("durasi_satuan"))} · ${esc(val("beban_kerja_jam_minggu") || "–")} jam/minggu</li></ul>
        <div class="job-card__footer"><span class="job-card__salary">${esc(gaji)}</span><span class="job-card__date">Tutup ${tglPendek(val("batas_lamaran"))}</span></div></article>`;
      icons();
    };
    const syncFlex = () => { $$("input[name='jadwal[]']", f).forEach((i) => { i.disabled = flex.checked; }); };
    const syncSistem = () => { const s = $("input[name=sistem_kerja]:checked", f)?.value; const lbl = $("label[for='f-alamat_kerja']"); if (lbl) lbl.innerHTML = "Alamat/area kerja" + (s === "onsite" || s === "hybrid" ? ' <span class="req" aria-hidden="true">*</span>' : ""); };
    flex.addEventListener("change", () => { syncFlex(); pratinjau(); });
    $$("input[name=sistem_kerja]", f).forEach((r) => r.addEventListener("change", syncSistem));
    f.addEventListener("input", pratinjau); f.addEventListener("change", pratinjau);
    syncFlex(); syncSistem(); pratinjau();
    if (f.hasAttribute("data-konfirmasi-publik")) {
      let lanjut = false;
      f.addEventListener("submit", (e) => { if (!lanjut && e.submitter && e.submitter.value === "publikasi") { e.preventDefault(); buka($("#modal-ubah-publik")); } });
      $("[data-konfirmasi-kirim]")?.addEventListener("click", () => { lanjut = true; $("#modal-ubah-publik").close(); f.requestSubmit($("#lw-publikasi")); });
    }
  }

  /* ---------- ADM-03 Tinjau verifikasi ---------- */
  function initKeputusan() {
    $$("[data-dok]").forEach((t) => t.addEventListener("click", () => {
      $$("[data-dok]").forEach((x) => x.setAttribute("aria-selected", String(x === t)));
      $$("[data-dok-panel]").forEach((p) => { p.hidden = p.dataset.dokPanel !== t.dataset.dok; });
    }));
    const f = $("[data-keputusan]"); if (!f) return;
    const tolak = () => $("input[name=keputusan]:checked", f)?.value === "tolak";
    const sync = () => { $("[data-bagian-tolak]", f).hidden = !tolak(); const s = $("[data-bagian-setuju]", f); if (s) s.hidden = tolak(); };
    $$("input[name=keputusan]", f).forEach((r) => r.addEventListener("change", sync)); sync();
    $("[data-buka-keputusan]", f).addEventListener("click", () => {
      const d = $("#modal-keputusan"); const b = $("[data-tombol-keputusan]");
      if (tolak()) {
        $("[data-teks-keputusan]", d).textContent = `Verifikasi ${f.dataset.nama} akan ditolak. Alasan ditampilkan kepada pengguna.`;
        b.className = "btn btn--danger"; b.textContent = "Tolak";
      } else {
        $("[data-teks-keputusan]", d).textContent = f.dataset.mahasiswa === "1" && f.dataset.batas ? `Setujui verifikasi ${f.dataset.nama}? Akses melamar berlaku sampai ${f.dataset.batas}.` : `Setujui verifikasi ${f.dataset.nama}?`;
        b.className = "btn btn--success"; b.textContent = "Setujui";
      }
      buka(d);
    });
  }

  /* ---------- Cegah kirim ganda (klik dua kali tombol Daftar/Simpan) ---------- */
  function initKirimSekali() {
    document.addEventListener("submit", (e) => {
      const f = e.target;
      if (e.defaultPrevented || (f.method || "").toLowerCase() === "get" || f.hasAttribute("data-boleh-ulang")) return;
      if (f.dataset.mengirim) { e.preventDefault(); return; }
      f.dataset.mengirim = "1";
      setTimeout(() => $$("button[type=submit], button:not([type])", f).forEach((b) => b.classList.add("is-loading")), 0);
      setTimeout(() => lepas(f), 10000);
    });
    const lepas = (f) => { delete f.dataset.mengirim; $$(".is-loading", f).forEach((b) => b.classList.remove("is-loading")); };
    window.addEventListener("pageshow", () => $$("form[data-mengirim]").forEach(lepas));
  }

  function init() { initKirimSekali(); initNav(); initDialog(); initTabs(); initForms(); initOtp(); initLowongan(); initKeputusan(); icons(); }
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", init); else init();
})();
