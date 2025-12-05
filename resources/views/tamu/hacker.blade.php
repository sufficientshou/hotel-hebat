<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SYSTEM BREACH DETECTED - HOTEL HEBAT</title>
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', monospace;
        }

        body {
            background: #000;
            color: #00ff00;
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        .matrix-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            opacity: 0.3;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #ff0000;
            padding-bottom: 20px;
            animation: glitch 2s infinite;
        }

        @keyframes glitch {
            0% { transform: translate(0); }
            20% { transform: translate(-2px, 2px); }
            40% { transform: translate(-2px, -2px); }
            60% { transform: translate(2px, 2px); }
            80% { transform: translate(2px, -2px); }
            100% { transform: translate(0); }
        }

        .header h1 {
            font-size: 3.5em;
            color: #ff0000;
            text-shadow: 0 0 20px #ff0000;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.2em;
            color: #ffff00;
        }

        .terminal-container {
            background: rgba(0, 20, 0, 0.3);
            border: 2px solid #00ff00;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 30px rgba(0, 255, 0, 0.3);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .data-stream {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent 49%, rgba(0, 255, 0, 0.1) 50%, transparent 51%);
            background-size: 10px 100%;
            animation: stream 0.3s linear infinite;
            pointer-events: none;
            opacity: 0.2;
        }

        @keyframes stream {
            0% { transform: translateY(0); }
            100% { transform: translateY(-10px); }
        }

        .terminal {
            min-height: 400px;
            position: relative;
            z-index: 1;
        }

        .terminal-line {
            margin-bottom: 15px;
            opacity: 0;
            animation: typewriter 3s steps(50) forwards;
            font-size: 1.1em;
        }

        @keyframes typewriter {
            from { 
                width: 0;
                opacity: 1;
            }
            to { 
                width: 100%;
                opacity: 1;
            }
        }

        .terminal-line:nth-child(1) { animation-delay: 0.5s; }
        .terminal-line:nth-child(2) { animation-delay: 1.5s; }
        .terminal-line:nth-child(3) { animation-delay: 3s; }
        .terminal-line:nth-child(4) { animation-delay: 4.5s; }
        .terminal-line:nth-child(5) { animation-delay: 6s; }
        .terminal-line:nth-child(6) { animation-delay: 7.5s; }
        .terminal-line:nth-child(7) { animation-delay: 9s; }
        .terminal-line:nth-child(8) { animation-delay: 10.5s; }
        .terminal-line:nth-child(9) { animation-delay: 12s; }
        .terminal-line:nth-child(10) { animation-delay: 13.5s; }
        .terminal-line:nth-child(11) { animation-delay: 15s; }
        .terminal-line:nth-child(12) { animation-delay: 16.5s; }

        .error { color: #ff4444; }
        .warning { color: #ffff00; }
        .success { color: #00ff00; }
        .info { color: #4488ff; }
        .hacker { color: #ff00ff; }
        .system { color: #00ffff; }

        .blink {
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .access-denied {
            text-align: center;
            font-size: 4em;
            color: #ff0000;
            text-shadow: 0 0 30px #ff0000;
            margin: 40px 0;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }

        .countdown {
            text-align: center;
            font-size: 5em;
            color: #ff0000;
            margin: 30px 0;
            font-weight: bold;
            text-shadow: 0 0 20px #ff0000;
        }

        .firewall-breach {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 6em;
            color: #ff0000;
            text-shadow: 0 0 50px #ff0000;
            animation: breach 3s infinite;
            display: none;
            pointer-events: none;
            z-index: 1000;
        }

        @keyframes breach {
            0%, 100% { opacity: 0; transform: translate(-50%, -50%) scale(1); }
            50% { opacity: 1; transform: translate(-50%, -50%) scale(1.2); }
        }

        .progress-section {
            margin: 30px 0;
        }

        .progress-label {
            color: #ffff00;
            margin-bottom: 10px;
            font-size: 1.1em;
        }

        .progress {
            height: 20px;
            background: #000;
            border: 1px solid #00ff00;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #ff0000, #ffff00);
            width: 0%;
            transition: width 2s ease;
        }

        .recovery-section {
            text-align: center;
            margin-top: 50px;
            display: none;
        }

        .btn-recovery {
            background: linear-gradient(45deg, #00ff00, #008000);
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 1.2em;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.3s ease;
        }

        .btn-recovery:hover {
            background: linear-gradient(45deg, #008000, #00ff00);
            box-shadow: 0 0 30px #00ff00;
            transform: scale(1.05);
        }

        .hacker-info {
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid #ff0000;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }

        .ip-address {
            color: #ffff00;
            font-weight: bold;
        }

        .encryption-key {
            color: #ff00ff;
            font-family: monospace;
            background: rgba(0, 0, 0, 0.5);
            padding: 5px 10px;
            border-radius: 5px;
        }

        .data-breach {
            background: rgba(255, 0, 0, 0.2);
            border: 1px solid #ff4444;
            border-radius: 10px;
            padding: 15px;
            margin: 15px 0;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2.5em;
            }
            
            .countdown {
                font-size: 3em;
            }
            
            .access-denied {
                font-size: 2.5em;
            }
            
            .terminal-line {
                font-size: 1em;
            }
        }
    </style>
</head>
<body>
    <!-- Matrix Background -->
    <canvas class="matrix-bg" id="matrix"></canvas>
    
    <!-- Firewall Breach Effect -->
    <div class="firewall-breach" id="firewallBreach">FIREWALL BREACHED</div>

    <div class="container">
        <div class="header">
            <h1>⚡ SYSTEM SECURITY BREACH DETECTED ⚡</h1>
            <p>UNAUTHORIZED ACCESS TO RESERVATION SYSTEM</p>
        </div>

        <div class="terminal-container">
            <div class="data-stream"></div>
            <div class="terminal" id="terminal">
                <div class="terminal-line">
                    <span class="system">[SYSTEM]</span> Initializing security protocols...
                </div>
                <div class="terminal-line">
                    <span class="success">[OK]</span> User session authenticated: <span class="ip-address">192.168.1.105</span>
                </div>
                <div class="terminal-line">
                    <span class="success">[OK]</span> Payment gateway connection established
                </div>
                <div class="terminal-line">
                    <span class="warning">[WARNING]</span> Unusual network traffic pattern detected
                </div>
                <div class="terminal-line">
                    <span class="error">[ALERT]</span> Multiple SQL injection attempts detected
                </div>
                <div class="terminal-line">
                    <span class="error">[CRITICAL]</span> Database encryption compromised
                </div>
                <div class="terminal-line">
                    <span class="hacker">[HACKER]</span> Access gained to user database
                </div>
                <div class="terminal-line">
                    <span class="hacker">[HACKER]</span> Extracting customer data...
                </div>
                <div class="terminal-line">
                    <span class="error">[EMERGENCY]</span> FIREWALL INTEGRITY: <span id="firewallIntegrity">87%</span>
                </div>
                <div class="terminal-line">
                    <span class="error blink">[BREACHED]</span> SYSTEM SECURITY COMPROMISED
                </div>
                <div class="terminal-line">
                    <span class="hacker">[HACKER]</span> Encryption key captured: <span class="encryption-key">0x4F9A2C7E1B</span>
                </div>
                <div class="terminal-line">
                    <span class="hacker">[HACKER]</span> Backdoor installed in reservation system
                </div>

                <div class="access-denied blink">
                    🔥 ACCESS DENIED 🔥
                </div>

                <div class="countdown" id="countdown">
                    10
                </div>

                <div class="terminal-line">
                    <span class="warning">[SYSTEM]</span> Automatic system shutdown in <span id="countdownText">10</span> seconds...
                </div>
            </div>
        </div>

        <!-- Data Breach Information -->
        <div class="data-breach">
            <div class="terminal-line">
                <span class="hacker">[DATA BREACH DETECTED]</span> The following information may have been compromised:
            </div>
            <div class="terminal-line">
                • Customer personal data
            </div>
            <div class="terminal-line">
                • Payment information
            </div>
            <div class="terminal-line">
                • Reservation details
            </div>
            <div class="terminal-line">
                • System credentials
            </div>
        </div>

        <!-- Progress Bars -->
        <div class="progress-section">
            <div class="progress-label">Data Extraction Progress</div>
            <div class="progress">
                <div class="progress-bar" id="dataProgress"></div>
            </div>
        </div>

        <div class="progress-section">
            <div class="progress-label">System Control Compromise</div>
            <div class="progress">
                <div class="progress-bar" id="systemProgress"></div>
            </div>
        </div>

        <!-- Recovery Section -->
        <div class="recovery-section" id="recoverySection">
            <div class="terminal-line">
                <span class="info">[SYSTEM RECOVERY]</span> Emergency protocols activated
            </div>
            <button class="btn-recovery" onclick="returnToSafety()">
                <i class="fas fa-shield-alt me-2"></i>RETURN TO SAFETY
            </button>
        </div>
    </div>

    <script>
        // Matrix background effect
        const canvas = document.getElementById('matrix');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }

        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%&*<>[]{}()";
        const charArray = chars.split("");
        const fontSize = 14;
        const columns = canvas.width / fontSize;
        const drops = [];

        for(let x = 0; x < columns; x++) {
            drops[x] = Math.random() * canvas.height;
        }

        function drawMatrix() {
            ctx.fillStyle = "rgba(0, 0, 0, 0.04)";
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            
            ctx.fillStyle = "#0F0";
            ctx.font = fontSize + "px monospace";

            for(let i = 0; i < drops.length; i++) {
                const text = charArray[Math.floor(Math.random() * charArray.length)];
                ctx.fillText(text, i * fontSize, drops[i] * fontSize);
                
                if(drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                    drops[i] = 0;
                }
                drops[i]++;
            }
        }

        setInterval(drawMatrix, 35);

        // Hack simulation sequence
        let countdown = 10;
        const countdownElement = document.getElementById('countdown');
        const countdownText = document.getElementById('countdownText');
        const firewallBreach = document.getElementById('firewallBreach');
        const recoverySection = document.getElementById('recoverySection');
        const dataProgress = document.getElementById('dataProgress');
        const systemProgress = document.getElementById('systemProgress');
        const firewallIntegrity = document.getElementById('firewallIntegrity');

        function startHackSequence() {
            // Start countdown
            const countdownInterval = setInterval(() => {
                countdown--;
                countdownElement.textContent = countdown;
                countdownText.textContent = countdown;
                
                // Update progress bars
                const progress = ((10 - countdown) / 10) * 100;
                dataProgress.style.width = Math.min(progress + 20, 100) + '%';
                systemProgress.style.width = Math.min(progress + 10, 100) + '%';
                
                // Update firewall integrity
                const integrity = Math.max(87 - (progress * 0.8), 0);
                firewallIntegrity.textContent = Math.round(integrity) + '%';
                
                if (countdown === 7) {
                    firewallBreach.style.display = 'block';
                }
                
                if (countdown === 3) {
                    addTerminalMessage("[HACKER] Credit card data accessed...", "hacker");
                }
                
                if (countdown <= 0) {
                    clearInterval(countdownInterval);
                    showRecoveryOptions();
                }
            }, 1000);

            // Add additional hack messages
            setTimeout(() => {
                addTerminalMessage("[HACKER] Admin privileges obtained", "hacker");
            }, 8000);

            setTimeout(() => {
                addTerminalMessage("[HACKER] Installing persistent backdoor...", "hacker");
            }, 11000);

            setTimeout(() => {
                addTerminalMessage("[HACKER] Reservation system fully compromised", "hacker");
            }, 13000);
        }

        function addTerminalMessage(message, type = "info") {
            const terminal = document.getElementById('terminal');
            const newLine = document.createElement('div');
            newLine.className = `terminal-line ${type}`;
            newLine.textContent = message;
            newLine.style.animation = 'typewriter 3s steps(50) forwards';
            terminal.appendChild(newLine);
            terminal.scrollTop = terminal.scrollHeight;
        }

        function showRecoveryOptions() {
            setTimeout(() => {
                addTerminalMessage("[SYSTEM] All security protocols failed", "error");
                addTerminalMessage("[SYSTEM] Manual intervention required", "warning");
                recoverySection.style.display = 'block';
                
                // Add final messages
                setTimeout(() => {
                    addTerminalMessage("[EMERGENCY] Contact system administrator immediately", "error blink");
                }, 2000);
            }, 2000);
        }

        function returnToSafety() {
            // Redirect back to the reservation page
            window.location.href = "{{ route('tamu.rooms') }}";
        }

        // Add random glitch effects
        setInterval(() => {
            if (Math.random() > 0.7) {
                document.body.style.filter = `hue-rotate(${Math.random() * 360}deg) brightness(${0.6 + Math.random() * 0.8})`;
                setTimeout(() => {
                    document.body.style.filter = 'none';
                }, 200);
            }
        }, 3000);

        // Add click effect
        document.addEventListener('click', function() {
            document.body.style.background = '#ff0000';
            setTimeout(() => {
                document.body.style.background = '#000';
            }, 100);
        });

        // Start the hack sequence
        setTimeout(startHackSequence, 16000);
    </script>
</body>
</html>