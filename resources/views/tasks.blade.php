<!DOCTYPE html>
<html>
<head>
    <style>
    .task-text {
    cursor: pointer;
    flex-grow: 1;
    }
.task-text:hover {
    text-decoration: underline;
}
    body {
        background-color: #FFF9E3; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 50px;
    }

    /* 2. 主卡片容器 */
    .container {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(184, 174, 140, 0.2);
        width: 100%;
        max-width: 400px;
    }

    h1 { color: #333; text-align: center; }

    /* 3. 輸入框與按鈕 */
    #task-form { display: flex; gap: 10px; margin-bottom: 20px; }
    
    input[type="text"] {
        flex: 1;
        padding: 10px;
        border: 2px solid #ddd;
        border-radius: 6px;
        outline: none;
    }
    
    input[type="text"]:focus { border-color: #4caf50; }

    button[type="submit"] {
        background-color: #FFB347; 
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 6px;
        cursor: pointer;
    }

    /* 4. 清單樣式 */
    ul { list-style: none; padding: 0; }
    
    li {
        background: #fff;
        border-bottom: 1px solid #eee;
        padding: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.2s ease;
    }

    li:hover {
    background-color: #FFFDE7; /* 變回一點點更亮的黃色 */
    transform: scale(1.02);    /* 微微放大 1.02 倍 */
    box-shadow: 0 4px 10px rgba(0,0,0,0.05); /* 增加一點點陰影深度 */
}
</style>
    <title>我的待辦清單</title>
</head>
<body>
    <div class="container">

        <h1>📋 我的動態待辦清單</h1>
    
<form id="task-form">
    @csrf
    <input type="text" id="task-title" placeholder="想做點什麼？" required>
    <button type="submit">新增任務</button>
</form>

<hr>

<ul id="task-list">
    @foreach ($tasks as $task)
        <li id="task-{{ $task->id }}">
    <span class="task-text" ondblclick="editTask({{ $task->id }}, this)">
        {{ $task->title }}
    </span>
    
    <button onclick="deleteTask({{ $task->id }})" style="border:none; background:none; cursor:pointer;">🗑️</button>
</li>
    @endforeach
</ul>

<script>
// 1. 處理新增 (AJAX)
document.getElementById('task-form').addEventListener('submit', function(e) {
    e.preventDefault(); // 阻止頁面跳轉

    let title = document.getElementById('task-title').value;

    fetch('/tasks', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ title: title })
    })
    .then(response => response.json())
    .then(data => {
        // 在清單中直接塞入新的一列，不用重新整理頁面
        let li = `<li id="task-${data.id}">${data.title} <button onclick="deleteTask(${data.id})" style="color:red;">🗑️</button></li>`;
        document.getElementById('task-list').insertAdjacentHTML('beforeend', li);
        document.getElementById('task-title').value = ''; // 清空輸入框
    });
});

// 2. 處理刪除 (AJAX)
function deleteTask(id) {
    if(!confirm('確定要刪除嗎？')) return;

    fetch(`/tasks/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            document.getElementById(`task-${id}`).remove(); // 直接把該行 HTML 移走
        }
    });
}
// 1. 雙擊後把文字換成 input
function editTask(id, spanElement) {
    let oldTitle = spanElement.innerText;
    let input = document.createElement('input');
    input.type = 'text';
    input.value = oldTitle;
    input.className = 'edit-input'; // 可以自己加 CSS

    // 當輸入框失去焦點或按 Enter 時存檔
    input.onblur = function() { saveTask(id, input, spanElement); };
    input.onkeydown = function(e) { if(e.key === 'Enter') input.blur(); };

    spanElement.innerHTML = '';
    spanElement.appendChild(input);
    input.focus();
}

// 2. 傳送 AJAX 更新資料庫
function saveTask(id, input, spanElement) {
    let newTitle = input.value;

    fetch(`/tasks/${id}`, {
        method: 'PATCH', // 更新通常使用 PATCH 或 PUT
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ title: newTitle })
    })
    .then(response => response.json())
    .then(data => {
        spanElement.innerText = data.title; // 改回文字
    });
}
</script>
