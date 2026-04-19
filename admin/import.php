<?php
/**
 * Admin Panel - Testlarni import qilish
 * DOCX fayl yoki text orqali savollarni avtomatik yuklash
 *
 * FORMAT:
 * ? Savol matni
 * + To'g'ri javob
 * - Xato javob
 * - Xato javob
 * - Xato javob
 */
$page_title = 'Import';
require_once 'admin_header.php';

$success = '';
$error = '';
$imported_count = 0;

// Fanlar ro'yxati
$subjects_result = mysqli_query($conn, "SELECT * FROM subjects ORDER BY name");
$subjects = [];
while ($row = mysqli_fetch_assoc($subjects_result)) {
    $subjects[] = $row;
}

/**
 * DOCX fayldan text ajratib olish
 */
function extractTextFromDocx($filepath) {
    $zip = new ZipArchive();
    if ($zip->open($filepath) !== true) {
        return false;
    }

    $content = $zip->getFromName('word/document.xml');
    $zip->close();

    if ($content === false) {
        return false;
    }

    // XML dan text olish
    $xml = new DOMDocument();
    $xml->loadXML($content, LIBXML_NOERROR | LIBXML_NOWARNING);

    $text = '';
    $paragraphs = $xml->getElementsByTagNameNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'p');

    foreach ($paragraphs as $p) {
        $line = '';
        $runs = $p->getElementsByTagNameNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'r');
        foreach ($runs as $r) {
            $texts = $r->getElementsByTagNameNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 't');
            foreach ($texts as $t) {
                $line .= $t->textContent;
            }
        }
        $line = trim($line);
        if ($line !== '') {
            $text .= $line . "\n";
        }
    }

    return $text;
}

/**
 * Textni savollar ro'yxatiga parse qilish
 * Format: ? savol, + to'g'ri, - xato
 */
function parseQuestions($text) {
    $questions = [];
    $lines = preg_split('/\r?\n/', trim($text));

    $current_question = null;
    $correct_answer = '';
    $wrong_answers = [];

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') continue;

        // Savolni aniqlash: ? bilan boshlanadi
        if (preg_match('/^\?\s*(.+)/', $line, $m)) {
            // Oldingi savolni saqlash
            if ($current_question !== null && $correct_answer !== '' && count($wrong_answers) >= 3) {
                $questions[] = buildQuestion($current_question, $correct_answer, $wrong_answers);
            }
            $current_question = trim($m[1]);
            $correct_answer = '';
            $wrong_answers = [];
        }
        // To'g'ri javob: + bilan boshlanadi
        elseif (preg_match('/^\+\s*(.+)/', $line, $m)) {
            $correct_answer = trim($m[1]);
        }
        // Xato javob: - bilan boshlanadi
        elseif (preg_match('/^\-\s*(.+)/', $line, $m)) {
            $wrong_answers[] = trim($m[1]);
        }
    }

    // Oxirgi savolni ham qo'shish
    if ($current_question !== null && $correct_answer !== '' && count($wrong_answers) >= 3) {
        $questions[] = buildQuestion($current_question, $correct_answer, $wrong_answers);
    }

    return $questions;
}

/**
 * Savol tuzish: to'g'ri javob random joyga qo'yiladi
 */
function buildQuestion($question_text, $correct, $wrongs) {
    // Faqat 3 ta xato javob olish
    $wrongs = array_slice($wrongs, 0, 3);

    // Barcha variantlar: to'g'ri + 3 xato
    $options = $wrongs;
    // To'g'ri javobni random joyga qo'shish
    $correct_pos = rand(0, 3); // 0-3
    array_splice($options, $correct_pos, 0, [$correct]);

    return [
        'question' => $question_text,
        'option1' => $options[0],
        'option2' => $options[1],
        'option3' => $options[2],
        'option4' => $options[3],
        'correct_answer' => $correct_pos + 1 // 1-4
    ];
}

// Form yuborilganda
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'import') {
    $subject_id = (int)($_POST['subject_id'] ?? 0);

    if ($subject_id <= 0) {
        $error = 'Fan tanlang!';
    } else {
        $raw_text = '';

        // DOCX fayl yuklangan bo'lsa
        if (isset($_FILES['docx_file']) && $_FILES['docx_file']['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['docx_file']['tmp_name'];
            $name = $_FILES['docx_file']['name'];
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            if ($ext !== 'docx') {
                $error = 'Faqat .docx fayl yuklang!';
            } else {
                $raw_text = extractTextFromDocx($tmp);
                if ($raw_text === false) {
                    $error = 'DOCX faylni o\'qishda xatolik!';
                }
            }
        }
        // Yoki text maydoni to'ldirilgan bo'lsa
        elseif (!empty(trim($_POST['text_input'] ?? ''))) {
            $raw_text = trim($_POST['text_input']);
        } else {
            $error = 'DOCX fayl yuklang yoki text kiriting!';
        }

        if (empty($error) && !empty($raw_text)) {
            $questions = parseQuestions($raw_text);

            if (empty($questions)) {
                $error = 'Savollar topilmadi! Formatni tekshiring: ? savol, + to\'g\'ri javob, - xato javob';
            } else {
                // DB ga saqlash
                $stmt = mysqli_prepare($conn, "INSERT INTO questions (subject_id, question, option1, option2, option3, option4, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");

                foreach ($questions as $q) {
                    mysqli_stmt_bind_param($stmt, "isssssi",
                        $subject_id,
                        $q['question'],
                        $q['option1'],
                        $q['option2'],
                        $q['option3'],
                        $q['option4'],
                        $q['correct_answer']
                    );
                    if (mysqli_stmt_execute($stmt)) {
                        $imported_count++;
                    }
                }
                mysqli_stmt_close($stmt);

                if ($imported_count > 0) {
                    $success = $imported_count . ' ta savol muvaffaqiyatli import qilindi!';
                } else {
                    $error = 'Import qilishda xatolik yuz berdi!';
                }
            }
        }
    }
}
?>

<div class="content-container" style="padding-top: 30px;">
    <div class="page-header fade-in">
        <h2><i class="bi bi-cloud-upload me-2"></i>Testlarni Import Qilish</h2>
        <p>DOCX fayl yuklang yoki textni to'g'ridan-to'g'ri joylashtiring</p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success fade-in">
            <i class="bi bi-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger fade-in">
            <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- Format ko'rsatma -->
    <div class="glass p-3 mb-4 fade-in">
        <h5><i class="bi bi-info-circle me-2"></i>Format qoidalari:</h5>
        <div style="background: rgba(0,0,0,0.3); border-radius: 10px; padding: 15px; font-family: monospace; font-size: 0.9rem; line-height: 1.8;">
            <span style="color: #ffd700;">?</span> <span style="color: #fff;">Bu yerga savol matni yoziladi</span><br>
            <span style="color: #00ff88;">+</span> <span style="color: #fff;">To'g'ri javob</span><br>
            <span style="color: #ff6b6b;">-</span> <span style="color: #fff;">Xato javob 1</span><br>
            <span style="color: #ff6b6b;">-</span> <span style="color: #fff;">Xato javob 2</span><br>
            <span style="color: #ff6b6b;">-</span> <span style="color: #fff;">Xato javob 3</span><br>
            <br>
            <span style="color: #ffd700;">?</span> <span style="color: #fff;">Ikkinchi savol...</span><br>
            <span style="color: #00ff88;">+</span> <span style="color: #fff;">To'g'ri javob</span><br>
            <span style="color: #ff6b6b;">-</span> <span style="color: #fff;">Xato javob 1</span><br>
            <span style="color: #ff6b6b;">-</span> <span style="color: #fff;">Xato javob 2</span><br>
            <span style="color: #ff6b6b;">-</span> <span style="color: #fff;">Xato javob 3</span>
        </div>
        <small class="mt-2 d-block" style="color: var(--text-light);">
            <i class="bi bi-lightbulb me-1"></i>Har bir savolda 1 ta <strong>+</strong> (to'g'ri) va kamida 3 ta <strong>-</strong> (xato) javob bo'lishi kerak.
            To'g'ri javob avtomatik random joyga qo'yiladi.
        </small>
    </div>

    <!-- Import form -->
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="import">

        <!-- Fan tanlash -->
        <div class="glass p-3 mb-3 fade-in">
            <label class="form-label fw-bold"><i class="bi bi-book me-2"></i>Fan tanlang:</label>
            <select name="subject_id" class="form-select glass-input" required>
                <option value="">-- Fan tanlang --</option>
                <?php foreach ($subjects as $s): ?>
                    <option value="<?php echo $s['id']; ?>" <?php echo ((int)($_POST['subject_id'] ?? 0) === (int)$s['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($s['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- 1-usul: DOCX fayl -->
        <div class="glass p-3 mb-3 fade-in">
            <label class="form-label fw-bold"><i class="bi bi-file-earmark-word me-2"></i>1-usul: DOCX fayl yuklash</label>
            <input type="file" name="docx_file" accept=".docx" class="form-control glass-input">
            <small style="color: var(--text-light);">Faqat .docx format qabul qilinadi</small>
        </div>

        <!-- 2-usul: Text -->
        <div class="glass p-3 mb-3 fade-in">
            <label class="form-label fw-bold"><i class="bi bi-textarea-t me-2"></i>2-usul: Textni joylashtiring</label>
            <textarea name="text_input" class="form-control glass-input" rows="15"
                      placeholder="? Savol matni&#10;+ To'g'ri javob&#10;- Xato javob 1&#10;- Xato javob 2&#10;- Xato javob 3&#10;&#10;? Keyingi savol...&#10;+ To'g'ri javob&#10;- Xato javob 1&#10;- Xato javob 2&#10;- Xato javob 3"
                      style="font-family: monospace; font-size: 0.9rem; min-height: 300px;"><?php echo htmlspecialchars($_POST['text_input'] ?? ''); ?></textarea>
            <small style="color: var(--text-light);">DOCX fayl yuklansangiz, text maydoni e'tiborga olinmaydi</small>
        </div>

        <!-- Yuborish -->
        <div class="text-center fade-in mb-4">
            <button type="submit" class="btn-glass btn-glass-success" style="font-size: 1.1rem; padding: 14px 40px;"
                    onclick="return confirm('Savollarni import qilishni tasdiqlaysizmi?')">
                <i class="bi bi-cloud-upload me-2"></i>Import qilish
            </button>
        </div>
    </form>

    <!-- Orqaga -->
    <div class="text-center fade-in">
        <a href="<?php echo BASE_URL; ?>/admin/questions.php" class="btn-glass btn-glass-secondary">
            <i class="bi bi-arrow-left me-2"></i>Savollarga qaytish
        </a>
    </div>
</div>

<?php require_once 'admin_footer.php'; ?>
