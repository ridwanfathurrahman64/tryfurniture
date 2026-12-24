// Tempel di Google Sheets > Extensions > Apps Script.
// TOKEN harus sama dengan APPS_SCRIPT_TOKEN di includes/config.local.php
const TOKEN = 'ISI_DENGAN_TOKEN_ACAK';

const KOLOM = {
  pesanan: ['kode','tanggal','nama','wa','alamat','item','jumlah','subtotal','status'],
  custom:  ['kode','tanggal','nama','wa','jenis','panjang','lebar','tinggi','kayu','finishing','catatan','estimasi_min','estimasi_max','referensi','status'],
  ulasan:  ['tanggal','produk_id','nama','rating','komentar','status']
};

function doPost(e) {
  try {
    const req = JSON.parse(e.postData.contents);
    if (req.token !== TOKEN) return balas({ok:false, error:'token salah'});
    const kolom = KOLOM[req.table];
    if (!kolom) return balas({ok:false, error:'tabel tidak dikenal'});
    const sheet = ambilSheet(req.table, kolom);

    if (req.action === 'list') {
      const nilai = sheet.getDataRange().getDisplayValues();
      const judul = nilai.shift();
      const rows = nilai.map(r => Object.fromEntries(judul.map((k, i) => [k, r[i]])));
      return balas({ok:true, rows:rows});
    }

    if (req.action === 'append') {
      const row = req.row;
      if (req.file) row.referensi = simpanFile(req.file);
      const kunci = LockService.getScriptLock();
      kunci.waitLock(10000);
      // awalan ' mencegah isian pembeli dibaca sebagai rumus; nomor WA tetap utuh
      sheet.appendRow(kolom.map(k => {
        const v = row[k] === undefined ? '' : row[k];
        return typeof v === 'string' && (k === 'wa' || /^[=+\-@]/.test(v)) ? "'" + v : v;
      }));
      kunci.releaseLock();
      return balas({ok:true});
    }
    return balas({ok:false, error:'aksi tidak dikenal'});
  } catch (err) {
    return balas({ok:false, error:String(err)});
  }
}

function ambilSheet(nama, kolom) {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  let s = ss.getSheetByName(nama);
  if (!s) s = ss.insertSheet(nama);
  s.getRange(1, 1, 1, kolom.length).setValues([kolom]);
  s.setFrozenRows(1);
  return s;
}

function simpanFile(f) {
  const it = DriveApp.getFoldersByName('Referensi Custom Order');
  const folder = it.hasNext() ? it.next() : DriveApp.createFolder('Referensi Custom Order');
  const blob = Utilities.newBlob(Utilities.base64Decode(f.data), f.mime, f.name);
  return folder.createFile(blob).getUrl();
}

function balas(obj) {
  return ContentService.createTextOutput(JSON.stringify(obj)).setMimeType(ContentService.MimeType.JSON);
}

// Jalankan sekali dari editor untuk memberi izin Sheets & Drive
function setup() {
  Object.keys(KOLOM).forEach(n => ambilSheet(n, KOLOM[n]));
  DriveApp.getRootFolder();
}
