<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f8f9fa; }
        .navbar { background: linear-gradient(135deg, #007bff, #6610f2); box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .btn-primary { background-color: #007bff; border: none; border-radius: 8px; padding: 10px 20px; }
        .btn-primary:hover { background-color: #0056b3; }
        .table thead { background-color: #f1f4f9; }
        .action-btns .btn { padding: 5px 10px; border-radius: 6px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1"><i class="fa-solid fa-book-medical me-2"></i> ระบบจัดการคลังหนังสือ</span>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card p-4">
                <h5 class="mb-4 text-primary"><i class="fa-solid fa-pen-to-square me-2"></i> บันทึกข้อมูล</h5>
                <input type="hidden" id="book_id">
                <div class="mb-3">
                    <label class="form-label">ชื่อหนังสือ</label>
                    <input type="text" id="title" class="form-control" placeholder="ระบุชื่อหนังสือ">
                </div>
                <div class="mb-3">
                    <label class="form-label">ชื่อผู้แต่ง</label>
                    <input type="text" id="author" class="form-control" placeholder="ระบุชื่อผู้แต่ง">
                </div>
                <div class="mb-3">
                    <label class="form-label">ราคา (บาท)</label>
                    <input type="number" id="price" class="form-control" placeholder="0.00">
                </div>
                <div class="d-grid gap-2">
                    <button id="btn-save" class="btn btn-primary" onclick="saveData()">
                        <i class="fa-solid fa-save me-2"></i> บันทึกข้อมูล
                    </button>
                    <button id="btn-cancel" class="btn btn-secondary" style="display:none;" onclick="resetForm()">
                        ยกเลิกการแก้ไข
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4">
                <h5 class="mb-4 text-secondary"><i class="fa-solid fa-list me-2"></i> รายการหนังสือทั้งหมด</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ชื่อหนังสือ</th>
                                <th>ผู้แต่ง</th>
                                <th>ราคา</th>
                                <th class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody id="list">
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const api_url = 'api.php';

    function loadData() {
        fetch(api_url)
            .then(res => res.json())
            .then(data => {
                let html = '';
                data.forEach(book => {
                    html += `
                    <tr>
                        <td><strong>#${book.id}</strong></td>
                        <td>${book.title}</td>
                        <td><span class="badge bg-light text-dark">${book.author}</span></td>
                        <td>฿${parseFloat(book.price).toLocaleString()}</td>
                        <td class="text-center action-btns">
                            <button class="btn btn-warning btn-sm me-1" onclick='editMode(${JSON.stringify(book)})'>
                                <i class="fa-solid fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteData(${book.id})">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
                });
                document.getElementById('list').innerHTML = html;
            }).catch(err => console.log("Error:", err));
    }

    function saveData() {
        const id = document.getElementById('book_id').value;
        const bookData = {
            title: document.getElementById('title').value,
            author: document.getElementById('author').value,
            price: document.getElementById('price').value
        };
        
        if(!bookData.title || !bookData.author) return alert("กรุณากรอกข้อมูลให้ครบ");

        const method = id ? 'PUT' : 'POST';
        const url = id ? `${api_url}?id=${id}` : api_url;

        fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(bookData)
        }).then(() => {
            resetForm();
            loadData();
        });
    }

    function deleteData(id) {
        if(confirm('คุณแน่ใจหรือไม่ที่จะลบรายการนี้?')) {
            fetch(`${api_url}?id=${id}`, { method: 'DELETE' }).then(() => loadData());
        }
    }

    function editMode(book) {
        document.getElementById('book_id').value = book.id;
        document.getElementById('title').value = book.title;
        document.getElementById('author').value = book.author;
        document.getElementById('price').value = book.price;
        document.getElementById('btn-save').innerHTML = '<i class="fa-solid fa-sync me-2"></i> อัปเดตข้อมูล';
        document.getElementById('btn-save').className = 'btn btn-warning text-white';
        document.getElementById('btn-cancel').style.display = 'block';
    }

    function resetForm() {
        document.getElementById('book_id').value = '';
        document.getElementById('title').value = '';
        document.getElementById('author').value = '';
        document.getElementById('price').value = '';
        document.getElementById('btn-save').innerHTML = '<i class="fa-solid fa-save me-2"></i> บันทึกข้อมูล';
        document.getElementById('btn-save').className = 'btn btn-primary';
        document.getElementById('btn-cancel').style.display = 'none';
    }

    window.onload = loadData;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>