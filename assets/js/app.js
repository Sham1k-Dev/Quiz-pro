/**
 * Quiz App - Asosiy JavaScript
 * AJAX, test logikasi, animatsiyalar
 */

// ========== ODDIY TEST - Variantni tekshirish ==========
function checkAnswer(btn, questionId, selectedOption, correctAnswer) {
    // Ushbu savol uchun barcha variantlarni o'chirish
    const card = btn.closest('.question-card');
    const options = card.querySelectorAll('.option-btn');

    options.forEach(function(opt) {
        opt.classList.add('disabled');
        const optValue = parseInt(opt.getAttribute('data-option'));
        if (optValue === correctAnswer) {
            opt.classList.add('correct');
        }
    });

    if (selectedOption === correctAnswer) {
        btn.classList.add('correct');
    } else {
        btn.classList.add('wrong');
    }
}

// ========== IMTIHON - Variant tanlash ==========
function selectExamOption(btn, questionId) {
    const card = btn.closest('.question-card');
    const options = card.querySelectorAll('.exam-option');

    options.forEach(function(opt) {
        opt.classList.remove('selected');
    });

    btn.classList.add('selected');

    // Hidden input ga yozish
    const input = document.getElementById('answer_' + questionId);
    if (input) {
        input.value = btn.getAttribute('data-option');
    }

    updateProgress();
}

// ========== IMTIHON - Progress yangilash ==========
function updateProgress() {
    const total = document.querySelectorAll('.question-card').length;
    const answered = document.querySelectorAll('.exam-option.selected').length;
    const uniqueAnswered = new Set();

    document.querySelectorAll('.exam-option.selected').forEach(function(opt) {
        uniqueAnswered.add(opt.closest('.question-card').getAttribute('data-question'));
    });

    const count = uniqueAnswered.size;
    const percent = Math.round((count / total) * 100);

    const progressFill = document.getElementById('progressFill');
    const progressText = document.getElementById('progressText');

    if (progressFill) {
        progressFill.style.width = percent + '%';
    }
    if (progressText) {
        progressText.textContent = count + ' / ' + total + ' javob berildi';
    }
}

// ========== FANLARNI AJAX BILAN YUKLASH ==========
function loadSubjects(containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;

    container.innerHTML = '<div class="text-center py-4"><div class="loading-spinner"></div></div>';

    const xhr = new XMLHttpRequest();
    xhr.open('GET', BASE_URL + '/ajax/get_subjects.php', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                const data = JSON.parse(xhr.responseText);
                let html = '';

                if (data.length === 0) {
                    html = '<div class="text-center py-4"><p class="text-light">Hozircha fanlar mavjud emas</p></div>';
                } else {
                    html = '<div class="row g-3">';
                    const icons = ['📐', '📚', '🌍', '💻', '🔬', '📖', '🎨', '🎵'];
                    data.forEach(function(subject, index) {
                        const icon = icons[index % icons.length];
                        html += '<div class="col-6">';
                        html += '<a href="' + BASE_URL + '/pages/test_type.php?subject_id=' + subject.id + '" class="subject-card">';
                        html += '<span class="subject-icon">' + icon + '</span>';
                        html += '<div class="subject-name">' + escapeHtml(subject.name) + '</div>';
                        html += '<div class="subject-count">' + subject.question_count + ' ta savol</div>';
                        html += '</a></div>';
                    });
                    html += '</div>';
                }

                container.innerHTML = html;
            } catch(e) {
                container.innerHTML = '<div class="alert alert-glass alert-glass-danger">Xatolik yuz berdi</div>';
            }
        }
    };
    xhr.send();
}

// ========== HTML ESCAPE ==========
function escapeHtml(text) {
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(text));
    return div.innerHTML;
}

// ========== CONFIRM DIALOG ==========
function confirmAction(message) {
    return confirm(message);
}

// ========== ADMIN - Savol qo'shish formasi ==========
function addQuestionForm() {
    const form = document.getElementById('questionForm');
    if (form) {
        form.reset();
        const modal = new bootstrap.Modal(document.getElementById('questionModal'));
        modal.show();
    }
}

// ========== SMOOTH SCROLL ==========
document.addEventListener('DOMContentLoaded', function() {
    // Fade in elementlar
    const fadeElements = document.querySelectorAll('.fade-in');
    fadeElements.forEach(function(el, index) {
        el.style.animationDelay = (index * 0.1) + 's';
    });
});
