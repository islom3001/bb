<?php
// index.php - 30 Logical Games Platform
session_start();
$lang = $_GET['lang'] ?? 'uz';
$allowed_langs = ['uz', 'en', 'ru', 'tj'];
if (!in_array($lang, $allowed_langs)) $lang = 'uz';

// Translations
$translations = [
    'uz' => [
        'title' => '30 Mantiqiy O\'yinlar',
        'play' => 'O\'ynash',
        'score' => 'Hisob',
        'leaderboard' => 'Liderlar',
        'dark_mode' => 'Tungi rejim',
        'light_mode' => 'Kunduzgi rejim',
        'sound_on' => 'Ovoz: Yoqilgan',
        'sound_off' => 'Ovoz: O\'chirilgan',
        'close' => 'Yopish',
        'submit_score' => 'Natijani saqlash',
        'name_placeholder' => 'Ismingizni kiriting',
        'game_over' => 'O\'yin Tugadi!',
        'you_won' => 'G\'alaba!',
        'select_game' => 'O\'yin tanlang',
        'levels' => [
            'Xotira O\'yini', '15 Puzzle', 'Matematik Test', 'Sudoku (Demo)', 'Shashka (Demo)',
            'Nim O\'yini', 'Labirint', 'So\'z Topish', 'Ranglar Mosligi', 'Ketma-ketlik',
            'Mantiqiy Zanjir', 'Qochish Xonasi', 'Satrlar', 'Tetris (Demo)', 'Iloncha (Demo)',
            '2048 (Demo)', 'Boshqotirma', 'Geometriya', 'Tez Hisob', 'Pattern',
            'Strategiya', 'Blits Shaxmat', 'Krossvord', 'Quiz Master', 'Refleks',
            'Miner (Demo)', 'Poker (Demo)', 'Balkon', 'Tangram', 'Ultimate IQ'
        ]
    ],
    'en' => [
        'title' => '30 Logical Games',
        'play' => 'Play',
        'score' => 'Score',
        'leaderboard' => 'Leaderboard',
        'dark_mode' => 'Dark Mode',
        'light_mode' => 'Light Mode',
        'sound_on' => 'Sound: On',
        'sound_off' => 'Sound: Off',
        'close' => 'Close',
        'submit_score' => 'Save Score',
        'name_placeholder' => 'Enter your name',
        'game_over' => 'Game Over!',
        'you_won' => 'You Won!',
        'select_game' => 'Select Game',
        'levels' => [
            'Memory Game', '15 Puzzle', 'Math Quiz', 'Sudoku (Demo)', 'Checkers (Demo)',
            'Nim Game', 'Maze', 'Word Search', 'Color Match', 'Sequence',
            'Logic Chain', 'Escape Room', 'Rows', 'Tetris (Demo)', 'Snake (Demo)',
            '2048 (Demo)', 'Jigsaw', 'Geometry', 'Fast Math', 'Pattern',
            'Strategy', 'Blitz Chess', 'Crossword', 'Quiz Master', 'Reflex',
            'Minesweeper (Demo)', 'Poker (Demo)', 'Balcony', 'Tangram', 'Ultimate IQ'
        ]
    ],
    'ru' => [
        'title' => '30 Логических Игр',
        'play' => 'Играть',
        'score' => 'Счет',
        'leaderboard' => 'Лидеры',
        'dark_mode' => 'Темный режим',
        'light_mode' => 'Светлый режим',
        'sound_on' => 'Звук: Вкл',
        'sound_off' => 'Звук: Выкл',
        'close' => 'Закрыть',
        'submit_score' => 'Сохранить',
        'name_placeholder' => 'Введите имя',
        'game_over' => 'Игра Окончена!',
        'you_won' => 'Победа!',
        'select_game' => 'Выберите игру',
        'levels' => [
            'Память', 'Пятнашки', 'Математика', 'Судоку (Демо)', 'Шашки (Демо)',
            'Ним', 'Лабиринт', 'Поиск слов', 'Цвета', 'Последовательность',
            'Логическая цепь', 'Квест', 'Ряды', 'Тетрис (Демо)', 'Змейка (Демо)',
            '2048 (Демо)', 'Пазл', 'Геометрия', 'Быстрый счет', 'Узор',
            'Стратегия', 'Блиц Шахматы', 'Кроссворд', 'Викторина', 'Рефлекс',
            'Сапер (Демо)', 'Покер (Демо)', 'Балкон', 'Танграм', 'Ультима IQ'
        ]
    ],
    'tj' => [
        'title' => '30 Бозии Мантиқӣ',
        'play' => 'Бозӣ кардан',
        'score' => 'Хол',
        'leaderboard' => 'Роҳбарон',
        'dark_mode' => 'Режими шабона',
        'light_mode' => 'Режими рӯзона',
        'sound_on' => 'Овоз: Фаъол',
        'sound_off' => 'Овоз: Хомӯш',
        'close' => 'Пӯшидан',
        'submit_score' => 'Сабти натиҷа',
        'name_placeholder' => 'Номи худро ворид кунед',
        'game_over' => 'Бозӣ анҷом ёфт!',
        'you_won' => 'Ғалаба!',
        'select_game' => 'Бозиро интихоб кунед',
        'levels' => [
            'Бозии Хотир', '15 Пазл', 'Санҷиши Математикӣ', 'Судоку (Демо)', 'Шашка (Демо)',
            'Ним', 'Лабирант', 'Ҷустуҷӯи Калима', 'Мутобиқати Ранг', 'Пайдарпаӣ',
            'Занҷири Мантиқӣ', 'Утоқи Гурез', 'Сатрҳо', 'Тетрис (Демо)', 'Морча (Демо)',
            '2048 (Демо)', 'Пазл', 'Геометрия', 'Ҳисоби Тез', 'Нақш',
            'Стратегия', 'Шаҳмоти Блитс', 'Кроссворд', 'Викторина', 'Рефлекс',
            'Минаёб (Демо)', 'Покер (Демо)', 'Балкон', 'Танграм', 'ИҚ Ултимо'
        ]
    ]
];

$t = $translations[$lang];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['title']; ?></title>
    <style>
        :root {
            --bg: #f0f2f5;
            --card-bg: rgba(255, 255, 255, 0.7);
            --text: #1a1a1a;
            --primary: #6c5ce7;
            --secondary: #a29bfe;
            --accent: #00cec9;
            --shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            --border: 1px solid rgba(255, 255, 255, 0.18);
            --glass: blur(10px);
        }

        [data-theme="dark"] {
            --bg: #0f0c29;
            --card-bg: rgba(20, 20, 40, 0.6);
            --text: #ffffff;
            --primary: #a29bfe;
            --secondary: #6c5ce7;
            --accent: #fd79a8;
            --shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            --border: 1px solid rgba(255, 255, 255, 0.05);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; transition: all 0.3s ease; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            color: var(--text);
            overflow-x: hidden;
        }

        [data-theme="dark"] body {
            background: linear-gradient(45deg, #0f0c29, #302b63, #24243e);
            background-size: 400% 400%;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 0; margin-bottom: 30px;
            backdrop-filter: var(--glass);
            background: var(--card-bg);
            border-radius: 15px;
            padding: 20px;
            box-shadow: var(--shadow);
            border: var(--border);
        }

        h1 { font-size: 2rem; text-transform: uppercase; letter-spacing: 2px; }

        .controls { display: flex; gap: 15px; flex-wrap: wrap; }
        
        button {
            padding: 10px 20px; border: none; border-radius: 50px;
            cursor: pointer; font-weight: bold;
            background: var(--primary); color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        button:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.3); }
        button:active { transform: scale(0.95); }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: var(--card-bg);
            backdrop-filter: var(--glass);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            border: var(--border);
            box-shadow: var(--shadow);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .card:hover { transform: translateY(-10px) scale(1.02); background: rgba(255,255,255,0.1); }
        .card h3 { margin-bottom: 10px; font-size: 1.2rem; }
        .card .icon { font-size: 3rem; margin-bottom: 10px; display: block; }
        
        /* Modal */
        .modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.8); z-index: 1000;
            justify-content: center; align-items: center;
            backdrop-filter: blur(5px);
        }
        .modal-content {
            background: var(--bg); padding: 30px; border-radius: 20px;
            width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto;
            position: relative; text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            animation: slideUp 0.4s ease;
        }
        @keyframes slideUp { from {transform: translateY(50px); opacity: 0;} to {transform: translateY(0); opacity: 1;} }

        .game-area {
            margin-top: 20px; padding: 20px;
            background: rgba(0,0,0,0.1); border-radius: 10px;
            min-height: 300px; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
        }

        /* Leaderboard Table */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid rgba(128,128,128,0.2); }
        th { color: var(--primary); }

        /* Specific Game Styles */
        .memory-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .memory-card { width: 60px; height: 60px; background: var(--primary); border-radius: 5px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 24px; color: transparent; }
        .memory-card.flipped { background: var(--accent); color: white; transform: rotateY(180deg); }
        
        .puzzle-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px; width: 300px; height: 300px; margin: 0 auto; }
        .puzzle-tile { background: var(--secondary); color: white; display: flex; align-items: center; justify-content: center; font-size: 20px; cursor: pointer; border-radius: 5px; }
        .puzzle-tile.empty { background: transparent; cursor: default; }

        .math-problem { font-size: 2rem; margin-bottom: 20px; font-weight: bold; }
        .math-options { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; width: 100%; max-width: 300px; }

        .hidden { display: none; }
        .fade-in { animation: fadeIn 0.5s; }
        @keyframes fadeIn { from {opacity: 0;} to {opacity: 1;} }

    </style>
</head>
<body data-theme="light">

<div class="container">
    <header>
        <h1><?php echo $t['title']; ?></h1>
        <div class="controls">
            <select onchange="changeLang(this.value)" style="padding: 10px; border-radius: 50px; border:none; background:var(--card-bg); color:var(--text);">
                <option value="uz" <?php echo $lang=='uz'?'selected':''; ?>>UZ</option>
                <option value="en" <?php echo $lang=='en'?'selected':''; ?>>EN</option>
                <option value="ru" <?php echo $lang=='ru'?'selected':''; ?>>RU</option>
                <option value="tj" <?php echo $lang=='tj'?'selected':''; ?>>TJ</option>
            </select>
            <button onclick="toggleTheme()" id="themeBtn"><?php echo $t['dark_mode']; ?></button>
            <button onclick="toggleSound()" id="soundBtn">🔊</button>
            <button onclick="showLeaderboard()" style="background: var(--accent);"><?php echo $t['leaderboard']; ?></button>
        </div>
    </header>

    <div class="grid" id="gamesGrid">
        <!-- Games generated by JS -->
    </div>
</div>

<!-- Game Modal -->
<div id="gameModal" class="modal">
    <div class="modal-content">
        <button onclick="closeModal()" style="position:absolute; top:10px; right:10px; background:red; padding:5px 15px;">X</button>
        <h2 id="modalTitle">Game Title</h2>
        <div id="gameUI" class="game-area">
            <!-- Game Content Injected Here -->
        </div>
        <div id="gameControls" style="margin-top:15px;">
            <button onclick="initGame()" style="background:orange;">Restart</button>
        </div>
    </div>
</div>

<!-- Leaderboard Modal -->
<div id="leaderModal" class="modal">
    <div class="modal-content">
        <button onclick="document.getElementById('leaderModal').style.display='none'" style="position:absolute; top:10px; right:10px; background:red; padding:5px 15px;">X</button>
        <h2><?php echo $t['leaderboard']; ?></h2>
        <table id="leaderTable">
            <thead><tr><th>#</th><th>Name</th><th>Game</th><th>Score</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<script>
    // State
    let currentLang = '<?php echo $lang; ?>';
    let isDark = false;
    let soundOn = true;
    let currentGameId = null;
    let score = 0;
    let gameInterval = null;
    
    // Audio Context for synthetic sounds (no files needed)
    const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    
    function playSound(type) {
        if (!soundOn) return;
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        
        if (type === 'click') {
            osc.frequency.value = 600;
            osc.type = 'sine';
            gain.gain.setValueAtTime(0.1, audioCtx.currentTime);
            osc.start();
            osc.stop(audioCtx.currentTime + 0.1);
        } else if (type === 'win') {
            osc.frequency.value = 800;
            osc.type = 'triangle';
            gain.gain.setValueAtTime(0.2, audioCtx.currentTime);
            osc.start();
            setTimeout(() => { osc.frequency.value = 1200; }, 100);
            setTimeout(() => { osc.frequency.value = 1600; }, 200);
            osc.stop(audioCtx.currentTime + 0.4);
        } else if (type === 'lose') {
            osc.frequency.value = 300;
            osc.type = 'sawtooth';
            gain.gain.setValueAtTime(0.2, audioCtx.currentTime);
            osc.start();
            setTimeout(() => { osc.frequency.value = 150; }, 200);
            osc.stop(audioCtx.currentTime + 0.4);
        }
    }

    // Data
    const games = <?php echo json_encode($t['levels'], JSON_UNESCAPED_UNICODE); ?>;
    const icons = ['🧠', '🧩', '🔢', '♟️', '🎲', '🌀', '🗺️', '🔤', '🎨', '🔗', '⛓️', '🚪', '➖', '🧱', '🐍', '🔟', '🖼️', '📐', '⚡', '🔷', '🏰', '⏱️', '❓', '👁️', '💣', '🃏', '🏠', '🔺', '👑'];

    // Init
    document.addEventListener('DOMContentLoaded', () => {
        renderGames();
        loadTheme();
    });

    function renderGames() {
        const grid = document.getElementById('gamesGrid');
        grid.innerHTML = '';
        games.forEach((game, index) => {
            const card = document.createElement('div');
            card.className = 'card fade-in';
            card.style.animationDelay = `${index * 0.05}s`;
            card.innerHTML = `
                <span class="icon">${icons[index % icons.length]}</span>
                <h3>${game}</h3>
                <button onclick="openGame(${index})"><?php echo $t['play']; ?></button>
            `;
            grid.appendChild(card);
        });
    }

    function changeLang(lang) {
        window.location.href = `?lang=${lang}`;
    }

    function toggleTheme() {
        isDark = !isDark;
        document.body.setAttribute('data-theme', isDark ? 'dark' : 'light');
        document.getElementById('themeBtn').innerText = isDark ? '<?php echo $t['light_mode']; ?>' : '<?php echo $t['dark_mode']; ?>';
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        playSound('click');
    }

    function loadTheme() {
        const saved = localStorage.getItem('theme');
        if (saved === 'dark') {
            isDark = true;
            document.body.setAttribute('data-theme', 'dark');
            document.getElementById('themeBtn').innerText = '<?php echo $t['light_mode']; ?>';
        }
    }

    function toggleSound() {
        soundOn = !soundOn;
        document.getElementById('soundBtn').innerText = soundOn ? '🔊' : '🔇';
        playSound('click');
    }

    function openGame(id) {
        currentGameId = id;
        score = 0;
        document.getElementById('modalTitle').innerText = games[id];
        document.getElementById('gameModal').style.display = 'flex';
        playSound('click');
        initGame();
    }

    function closeModal() {
        document.getElementById('gameModal').style.display = 'none';
        if (gameInterval) clearInterval(gameInterval);
        playSound('click');
    }

    function saveScore(finalScore) {
        const name = prompt("<?php echo $t['name_placeholder']; ?>", "Player");
        if (name) {
            const record = { name, game: games[currentGameId], score: finalScore, date: Date.now() };
            let leaders = JSON.parse(localStorage.getItem('leaders') || '[]');
            leaders.push(record);
            leaders.sort((a, b) => b.score - a.score);
            leaders = leaders.slice(0, 10); // Top 10
            localStorage.setItem('leaders', JSON.stringify(leaders));
            showLeaderboard();
            playSound('win');
        }
    }

    function showLeaderboard() {
        const modal = document.getElementById('leaderModal');
        const tbody = modal.querySelector('tbody');
        tbody.innerHTML = '';
        const leaders = JSON.parse(localStorage.getItem('leaders') || '[]');
        
        if (leaders.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" style="text-align:center">No records yet</td></tr>';
        } else {
            leaders.forEach((l, i) => {
                tbody.innerHTML += `<tr><td>${i+1}</td><td>${l.name}</td><td>${l.game}</td><td>${l.score}</td></tr>`;
            });
        }
        modal.style.display = 'flex';
        playSound('click');
    }

    // --- GAME LOGIC ENGINE ---
    function initGame() {
        const ui = document.getElementById('gameUI');
        ui.innerHTML = '';
        if (gameInterval) clearInterval(gameInterval);

        // Only 3 fully implemented games for demo, others show placeholder
        if (currentGameId === 0) startMemoryGame(ui);
        else if (currentGameId === 1) startPuzzle15(ui);
        else if (currentGameId === 2) startMathGame(ui);
        else {
            ui.innerHTML = `
                <h3 style="color:var(--accent)">${games[currentGameId]}</h3>
                <p>Demo Version: Logic implementation pending.</p>
                <p>Score: ${score} (Simulation)</p>
                <button onclick="simulateWin()" style="margin-top:10px">Simulate Win</button>
            `;
        }
    }

    function simulateWin() {
        score += 100;
        playSound('win');
        alert("Demo Win! Score: " + score);
        saveScore(score);
    }

    // Game 1: Memory
    function startMemoryGame(ui) {
        const emojis = ['🍎','🍌','🍒','🍇','🍉','🍋','🍍','🥝'];
        let cards = [...emojis, ...emojis].sort(() => Math.random() - 0.5);
        let flipped = [];
        let matched = 0;
        
        const grid = document.createElement('div');
        grid.className = 'memory-grid';
        
        cards.forEach((emoji, i) => {
            const card = document.createElement('div');
            card.className = 'memory-card';
            card.dataset.val = emoji;
            card.dataset.idx = i;
            card.onclick = () => flipCard(card, flipped, grid, () => {
                matched++;
                if (matched === 8) {
                    playSound('win');
                    score += 50;
                    setTimeout(() => saveScore(score), 500);
                }
            });
            grid.appendChild(card);
        });
        ui.appendChild(grid);
    }

    function flipCard(card, flipped, grid, callback) {
        if (flipped.length === 2 || card.classList.contains('flipped')) return;
        playSound('click');
        card.classList.add('flipped');
        card.innerText = card.dataset.val;
        flipped.push(card);

        if (flipped.length === 2) {
            if (flipped[0].dataset.val === flipped[1].dataset.val) {
                flipped = [];
                if (callback) callback();
            } else {
                setTimeout(() => {
                    flipped.forEach(c => {
                        c.classList.remove('flipped');
                        c.innerText = '';
                    });
                    flipped = [];
                }, 1000);
            }
        }
    }

    // Game 2: 15 Puzzle
    function startPuzzle15(ui) {
        let tiles = Array.from({length: 16}, (_, i) => (i + 1) % 16); // 0 is empty
        // Simple shuffle (not guaranteed solvable but ok for demo)
        for(let i=0; i<100; i++) {
            const zeroIdx = tiles.indexOf(0);
            const neighbors = [];
            if(zeroIdx%4!==0) neighbors.push(zeroIdx-1);
            if(zeroIdx%4!==3) neighbors.push(zeroIdx+1);
            if(zeroIdx>3) neighbors.push(zeroIdx-4);
            if(zeroIdx<12) neighbors.push(zeroIdx+4);
            const rand = neighbors[Math.floor(Math.random()*neighbors.length)];
            [tiles[zeroIdx], tiles[rand]] = [tiles[rand], tiles[zeroIdx]];
        }

        const grid = document.createElement('div');
        grid.className = 'puzzle-grid';
        
        function render() {
            grid.innerHTML = '';
            tiles.forEach((num, idx) => {
                const tile = document.createElement('div');
                tile.className = `puzzle-tile ${num===0?'empty':''}`;
                tile.innerText = num || '';
                if(num !== 0) {
                    tile.onclick = () => moveTile(idx, tiles, render, checkWin);
                }
                grid.appendChild(tile);
            });
        }
        render();
        ui.appendChild(grid);
    }

    function moveTile(idx, tiles, render, checkWin) {
        const zeroIdx = tiles.indexOf(0);
        const valid = [idx-1, idx+1, idx-4, idx+4];
        if (valid.includes(zeroIdx) && 
           !(idx%4===0 && zeroIdx===idx-1) && 
           !(idx%4===3 && zeroIdx===idx+1)) {
            [tiles[idx], tiles[zeroIdx]] = [tiles[zeroIdx], tiles[idx]];
            playSound('click');
            render();
            checkWin(tiles);
        }
    }

    function checkWin(tiles) {
        for(let i=0; i<15; i++) {
            if(tiles[i] !== i+1) return;
        }
        playSound('win');
        score += 100;
        setTimeout(() => saveScore(score), 500);
    }

    // Game 3: Math Quiz
    function startMathGame(ui) {
        nextMathQuestion(ui);
    }

    function nextMathQuestion(ui) {
        const a = Math.floor(Math.random()*20)+1;
        const b = Math.floor(Math.random()*20)+1;
        const ops = ['+', '-', '*'];
        const op = ops[Math.floor(Math.random()*3)];
        let ans;
        if(op=='+') ans=a+b;
        else if(op=='-') ans=a-b;
        else ans=a*b;

        const problem = document.createElement('div');
        problem.className = 'math-problem';
        problem.innerText = `${a} ${op} ${b} = ?`;
        
        const optsDiv = document.createElement('div');
        optsDiv.className = 'math-options';
        
        let answers = [ans, ans+1, ans-1, ans+Math.floor(Math.random()*5)+2].sort(()=>Math.random()-0.5);
        
        answers.forEach(val => {
            const btn = document.createElement('button');
            btn.innerText = val;
            btn.onclick = () => {
                if(val === ans) {
                    score += 10;
                    playSound('click');
                    ui.innerHTML = '';
                    nextMathQuestion(ui);
                } else {
                    playSound('lose');
                    alert("<?php echo $t['game_over']; ?> Score: " + score);
                    saveScore(score);
                }
            };
            optsDiv.appendChild(btn);
        });

        ui.innerHTML = '';
        ui.appendChild(problem);
        ui.appendChild(optsDiv);
    }

</script>
</body>
</html>
