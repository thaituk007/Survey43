<?php
/** 📖 README — เอกสารโครงการ + โครงสร้างเว็บ/ไฟล์/API/ฐานข้อมูลทั้งหมด (เฉพาะผู้ดูแลระบบ) */
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();
require_once APP_ROOT . '/includes/readme.php';
$pageTitle = 'README · โครงสร้างเว็บ';
$pageSub = 'เอกสารโครงการ โครงสร้างเว็บทั้งหมด ไฟล์ API และฐานข้อมูล — สร้างจากไฟล์จริงบนเซิร์ฟเวอร์';
$activeNav = 'readme';
$pageScripts = array('assets/js/readme.js');
$pageScript = 'ReadmeUI.init(document.getElementById("rm-root"));';
$RD = rm_md(rm_file('README.md'));
$docs = array('PRODUCT.md' => 'ผลิตภัณฑ์ (PRODUCT)', 'DESIGN.md' => 'ออกแบบ UI (DESIGN)', 'CLAUDE.md' => 'แนวทางพัฒนา (CLAUDE)');
$SM = rm_sitemap(); $DIRS = rm_dirs(); $DB = rm_db();
$nPages = 0; foreach ($SM as $g) $nPages += count($g['pages']);
$apis = rm_list('api'); $incs = rm_list('includes'); $js = rm_list('assets/js', 'js');
$dbN = 0; foreach ($DB as $g) $dbN += count($g);
audit('view', 'system', 'README', 'readme_structure', 'admin');
include __DIR__ . '/includes/layout_header.php';
?>
<div id="rm-root" class="rm">
  <div class="rm-kpis">
    <div><small>เวอร์ชัน</small><b>v<?= h(APP_VERSION) ?></b></div>
    <div><small>หน้าเว็บ</small><b><?= (int)$nPages ?></b></div>
    <div><small>API</small><b><?= count($apis) ?></b></div>
    <div><small>ไฟล์ตรรกะ (includes)</small><b><?= count($incs) ?></b></div>
    <div><small>ตารางฐานข้อมูล</small><b><?= (int)$dbN ?></b></div>
    <div><small>PHP</small><b><?= h(PHP_VERSION) ?></b></div>
  </div>
  <nav class="hp-tabs rm-tabs" role="tablist">
    <button type="button" data-tab="readme" class="on">📖 README</button>
    <button type="button" data-tab="sitemap">🗺 โครงสร้างเว็บ</button>
    <button type="button" data-tab="files">🧱 โครงสร้างไฟล์</button>
    <button type="button" data-tab="api">🔌 API</button>
    <button type="button" data-tab="db">🗄 ฐานข้อมูล</button>
    <button type="button" data-tab="docs">📝 เอกสารอื่น</button>
  </nav>

  <section data-pane="readme" class="rm-pane">
    <div class="rm-split">
      <aside class="rm-toc card"><input type="search" class="fc-q" data-toc-q placeholder="ค้นหาหัวข้อ…" aria-label="ค้นหาหัวข้อ">
        <ol><?php foreach ($RD['toc'] as $t): ?><li class="l<?= (int)$t[0] ?>"><a href="#<?= h($t[1]) ?>"><?= h($t[2]) ?></a></li><?php endforeach; ?></ol></aside>
      <article class="rm-doc card"><?= $RD['html'] ?: '<p>ไม่พบไฟล์ README.md</p>' ?></article>
    </div>
  </section>

  <section data-pane="sitemap" class="rm-pane" hidden>
    <p class="fc-note">แผนผังหน้าเว็บทั้งหมดของระบบ จัดกลุ่มตามเมนู (หน้าใหม่ที่ยังไม่อยู่ในกลุ่มจะถูกรวมใน "อื่น ๆ" อัตโนมัติ) · คอลัมน์ API คือ endpoint ที่หน้านั้นเรียกใช้</p>
    <div class="rm-map">
    <?php foreach ($SM as $g): if (!$g['pages']) continue; ?>
      <div class="card rm-grp"><h3><?= h($g['label']) ?> <em><?= count($g['pages']) ?></em></h3>
        <div class="table-wrap"><table class="table"><thead><tr><th>ชื่อหน้า</th><th>ไฟล์</th><th>API</th></tr></thead><tbody>
        <?php foreach ($g['pages'] as $p): ?><tr><td><b><?= h($p['title']) ?></b></td><td><a href="<?= h(url($p['file'])) ?>"><code><?= h($p['file']) ?></code></a></td><td><?= $p['api'] ? '<code>' . h($p['api']) . '</code>' : '<span class="muted">—</span>' ?></td></tr><?php endforeach; ?>
        </tbody></table></div></div>
    <?php endforeach; ?>
    </div>
    <div class="card rm-flow"><h3>ลำดับการทำงานของทุกหน้า</h3>
      <ol class="rm-steps"><li><code>หน้า.php</code> → <code>includes/bootstrap.php</code> (session · ล็อกอิน · CSRF · ค่าตั้งค่า)</li><li>กำหนด <code>$pageTitle · $activeNav · $pageScripts</code> → <code>includes/layout_header.php</code> (เมนูข้าง · แถบบน · ปุ่มส่งออก)</li><li>เนื้อหา + <code>assets/js/โมดูล.js</code> เรียก <code>api/โมดูล.php</code> ผ่าน <code>App.api()</code></li><li>API เรียก <code>includes/โมดูล.php</code> (คำนวณ + แคช <code>data/fc_*.json</code>) → <code>audit()</code> → JSON</li><li><code>includes/layout_footer.php</code> โหลด app.js · export.js · สคริปต์ของหน้า</li></ol></div>
  </section>

  <section data-pane="files" class="rm-pane" hidden>
    <div class="card"><h3>โฟลเดอร์</h3><div class="table-wrap"><table class="table"><thead><tr><th>โฟลเดอร์</th><th>หน้าที่</th><th class="num">ไฟล์</th><th class="num">ขนาด</th></tr></thead><tbody>
      <?php foreach ($DIRS as $d): ?><tr><td><code><?= h($d['dir']) ?></code></td><td><?= h($d['desc']) ?></td><td class="num"><?= (int)$d['n'] ?></td><td class="num"><?= h(rm_kb($d['size'])) ?></td></tr><?php endforeach; ?>
    </tbody></table></div></div>
    <details class="card rm-det" open><summary><b>includes/ — ตรรกะ (<?= count($incs) ?> ไฟล์)</b></summary><div class="table-wrap"><table class="table"><thead><tr><th>ไฟล์</th><th>คำอธิบาย (บรรทัดแรกของไฟล์)</th><th class="num">บรรทัด</th><th class="num">ขนาด</th></tr></thead><tbody>
      <?php foreach ($incs as $f): ?><tr><td><code><?= h($f['file']) ?></code></td><td><?= h($f['desc']) ?></td><td class="num"><?= number_format($f['lines']) ?></td><td class="num"><?= h($f['kb']) ?></td></tr><?php endforeach; ?></tbody></table></div></details>
    <details class="card rm-det"><summary><b>assets/js/ — JavaScript (<?= count($js) ?> ไฟล์)</b></summary><div class="table-wrap"><table class="table"><thead><tr><th>ไฟล์</th><th>คำอธิบาย</th><th class="num">บรรทัด</th><th class="num">ขนาด</th></tr></thead><tbody>
      <?php foreach ($js as $f): ?><tr><td><code><?= h($f['file']) ?></code></td><td><?= h($f['desc']) ?></td><td class="num"><?= number_format($f['lines']) ?></td><td class="num"><?= h($f['kb']) ?></td></tr><?php endforeach; ?></tbody></table></div></details>
  </section>

  <section data-pane="api" class="rm-pane" hidden>
    <div class="card"><h3>API ทั้งหมด (<?= count($apis) ?>)</h3><p class="fc-note">ทุก endpoint ต้องล็อกอิน · POST ตรวจ CSRF (<code>require_post()</code>) · ตอบ JSON ผ่าน <code>json_out()</code> · การดูข้อมูลบุคคลบันทึก <code>audit()</code></p>
      <div class="table-wrap"><table class="table"><thead><tr><th>Endpoint</th><th>คำอธิบาย</th><th class="num">บรรทัด</th></tr></thead><tbody>
      <?php foreach ($apis as $f): ?><tr><td><code>api/<?= h($f['file']) ?></code></td><td><?= h($f['desc']) ?></td><td class="num"><?= number_format($f['lines']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
  </section>

  <section data-pane="db" class="rm-pane" hidden>
    <?php foreach ($DB as $gname => $ts): ?>
      <div class="card rm-grp"><h3><?= h($gname) ?> <em><?= count($ts) ?></em></h3><div class="table-wrap"><table class="table"><thead><tr><th>ตาราง</th><th class="num">จำนวนแถว (โดยประมาณ)</th><th class="num">ขนาด</th><th>Engine</th></tr></thead><tbody>
      <?php foreach ($ts as $t): ?><tr><td><code><?= h($t['name']) ?></code></td><td class="num"><?= number_format($t['rows']) ?></td><td class="num"><?= h(rm_kb($t['size'])) ?></td><td><?= h($t['engine']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
    <?php endforeach; ?>
    <p class="fc-note">ฐานข้อมูลสำรวจแยกจาก HIS — ไม่มีการเขียนกลับ HIS โดยตรง (ใช้หน้า Sync กลับ HIS แบบมีขั้นตอนยืนยัน)</p>
  </section>

  <section data-pane="docs" class="rm-pane" hidden>
    <?php foreach ($docs as $f => $t): $d = rm_md(rm_file($f)); ?>
      <details class="card rm-det"><summary><b><?= h($t) ?></b> <small><code><?= h($f) ?></code></small></summary><div class="rm-doc"><?= $d['html'] ?: '<p>ไม่พบไฟล์</p>' ?></div></details>
    <?php endforeach; ?>
  </section>
</div>
<?php include __DIR__ . '/includes/layout_footer.php'; ?>
