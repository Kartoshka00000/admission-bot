<?php
session_start();
require_once "config.php";
include "includes/header.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Чат-бот приёмной комиссии</title>
<link rel="stylesheet" href="/css/form_login_registr.css">
<style>
.chat-container {
    max-width: 600px;
    margin: 50px auto;
    background: #270e40;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.4);
    color: #fff;
}

#messages {
    height: 400px;
    overflow-y: auto;
    border: 1px solid #08d9d6;
    padding: 10px;
    border-radius: 8px;
    background: #1b0a2a;
}

.msg {
    padding: 8px 12px;
    border-radius: 10px;
    margin: 10px 0;
    word-wrap: break-word;
}

.user {
    background: #08d9d6;
    color: #000;
    text-align: right;
}

.bot {
    background: #431c73;
    text-align: left;
}

.input-container {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

input {
    flex: 1;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
}

button {
    padding: 10px 20px;
    background: #08d9d6;
    color: #000;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: #0be7e3;
}

.specialty-btn {
    display: inline-block;
    margin: 5px 5px 0 0;
    padding: 6px 12px;
    background: #0047ab;
    color: #fff;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    transition: 0.3s;
}

.specialty-btn:hover {
    background: #003c96;
}
</style>
</head>
<body>

<div class="chat-container">
    <h2>Чат-бот приёмной комиссии</h2>

    <div id="messages"></div>

    <div class="input-container">
        <input type="text" id="userInput" placeholder="Введите вопрос...">
        <button id="sendBtn">Отправить</button>
    </div>

    <p class="back-home"><a href="index.php" style="color:#08d9d6;">Вернуться на главную</a></p>
</div>

<script>
let specialties = [];

document.getElementById("sendBtn").onclick = sendMessage;
document.getElementById("userInput").addEventListener("keypress", function(e){
    if (e.key === "Enter") sendMessage();
});

function sendMessage() {
    const input = document.getElementById("userInput");
    const text = input.value.trim();
    if (!text) return;

    addMessage(text, "user");
    input.value = "";

    fetch("/api/message.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: text })
    })
    .then(r => r.json())
    .then(data => {
        addMessage(data.reply, "bot");

        // Если API прислал список специальностей (бот предложил выбрать)
        if (data.specialties) {
            specialties = data.specialties;
            renderSpecialtyButtons(specialties);
        }
    });
}

function addMessage(text, sender) {
    const box = document.getElementById("messages");
    const div = document.createElement("div");
    div.className = "msg " + sender;
    div.innerHTML = text;
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
}

function renderSpecialtyButtons(specialties) {
    const box = document.getElementById("messages");

    specialties.forEach(s => {
        const btn = document.createElement("button");
        btn.className = "specialty-btn";
        btn.innerText = s.name;
        btn.onclick = () => selectSpecialty(s.id, s.name);
        box.appendChild(btn);
    });

    box.scrollTop = box.scrollHeight;
}

function selectSpecialty(id, name) {
    fetch("/api/message.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ specialty_id: id })
    })
    .then(r => r.json())
    .then(data => {
        addMessage("Вы выбрали специальность: " + name, "user");
        addMessage(data.reply, "bot");

        // удаляем кнопки после выбора
        document.querySelectorAll(".specialty-btn").forEach(btn => btn.remove());
    });
}
</script>

</body>
</html>

<?php include "includes/footer.php"; ?>
