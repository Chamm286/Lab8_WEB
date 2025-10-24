// JavaScript for email project

// Hiển thị file được chọn
function setupFileInput() {
    const fileInput = document.getElementById('fileInput');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                document.getElementById('fileName').textContent = file.name;
                document.getElementById('attachmentPreview').style.display = 'block';
            }
        });
    }
}

// Xóa file đã chọn
function clearFile() {
    document.getElementById('fileInput').value = '';
    document.getElementById('attachmentPreview').style.display = 'none';
}

// Làm mới form
function clearForm() {
    document.querySelector('form').reset();
    clearFile();
}

// Auto-hide alert after 5 seconds
function autoHideAlerts() {
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
}

// Thêm tính năng cho toolbar (cơ bản)
function setupEditorToolbar() {
    document.querySelectorAll('.editor-toolbar .btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const textarea = document.querySelector('textarea[name="content"]');
            if (!textarea) return;
            
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end);
            
            // Các tính năng cơ bản cho toolbar
            if (this.innerHTML === '<strong>B</strong>') {
                textarea.value = textarea.value.substring(0, start) + '**' + selectedText + '**' + textarea.value.substring(end);
            } else if (this.innerHTML === '<em>I</em>') {
                textarea.value = textarea.value.substring(0, start) + '*' + selectedText + '*' + textarea.value.substring(end);
            } else if (this.innerHTML === '<s>S</s>') {
                textarea.value = textarea.value.substring(0, start) + '~~' + selectedText + '~~' + textarea.value.substring(end);
            }
            
            textarea.focus();
        });
    });
}

// Initialize when document is ready
document.addEventListener('DOMContentLoaded', function() {
    setupFileInput();
    autoHideAlerts();
    setupEditorToolbar();
});