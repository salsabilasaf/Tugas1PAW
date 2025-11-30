document.addEventListener('DOMContentLoaded', function() {
    // Jadwal
    document.getElementById('scheduleForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('index.php', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('jadwalTableContainer').innerHTML = html;
            this.reset();
        });
    });

    // Tugas
    document.getElementById('taskForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('index.php', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('tugasTableContainer').innerHTML = html;
            this.reset();
            attachStatusListeners();
        });
    });

    // Status tugas (Selesai/Batalkan)
    function attachStatusListeners() {
        document.querySelectorAll('.status-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(form);
                fetch('index.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.text())
                .then(html => {
                    document.getElementById('tugasTableContainer').innerHTML = html;
                    attachStatusListeners();
                });
            });
        });

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_jadwal'])) {
            $idx = (int);$_POST['hapus_jadwal'];
            if (isset($data['schedules'][$idx])) {
                array_splice($data['schedules'], $idx, 1);
                file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
            }
            header("Location: index.php");
            exit;
        }

    }
    document.addEventListener('DOMContentLoaded', attachStatusListeners);
});