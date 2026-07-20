<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Site en maintenance</title>

<style>
body {
    margin:0;
    padding:0;
    background:#0a0014;
    font-family:Arial, sans-serif;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    text-align:center;
}

.container {
    padding:40px;
    border:2px solid #ff00ff;
    border-radius:15px;
    box-shadow:0 0 25px #ff00ff;
    background:rgba(0,0,0,0.4);
}

h1 {
    font-size:40px;
    color:#ff00ff;
    text-shadow:0 0 15px #ff00ff;
}

p {
    font-size:20px;
    margin-top:20px;
    opacity:0.9;
}

.loader {
    margin:30px auto 0;
    width:60px;
    height:60px;
    border:6px solid #ff00ff;
    border-top:6px solid transparent;
    border-radius:50%;
    animation:spin 1s linear infinite;
}

@keyframes spin {
    to { transform:rotate(360deg); }
}
</style>
</head>

<body>
<div class="container">
    <h1>🚧 Maintenance en cours 🚧</h1>
    <p>DJ AMUKO prépare une mise à jour qui va envoyer du lourd 🔥<br>
    Revenez dans quelques instants.</p>

    <div class="loader"></div>
</div>
</body>
</html>
