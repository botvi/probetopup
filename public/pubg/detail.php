<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Midasbuy - PUBG Mobile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; }
        .modal { display: none; opacity: 0; transition: opacity 0.3s ease; }
        .modal.active { display: flex; opacity: 1; }
        .modal-content { transform: scale(0.95); transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .modal.active .modal-content { transform: scale(1); }
    </style>
</head>
<body class="bg-slate-900 min-h-screen flex flex-col items-center justify-center p-4 relative overflow-hidden">
    
    <!-- Background Decor -->
    <div class="fixed top-[-10%] left-[-10%] w-[50%] h-[50%] bg-blue-600/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-yellow-500/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="w-full max-w-md bg-slate-800/80 backdrop-blur-xl rounded-[2rem] overflow-hidden shadow-[0_0_40px_rgba(0,0,0,0.5)] border border-slate-700 relative z-10">
        <div class="pt-8 pb-6 px-8 text-center border-b border-slate-700/50">
            <img src="img/pubg-logo.png" alt="PUBG Logo" class="h-12 mx-auto mb-4" onerror="this.src='https://upload.wikimedia.org/wikipedia/en/thumb/9/9f/PUBG_logo.png/220px-PUBG_logo.png'">
            <h2 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">Verifikasi Akun</h2>
            <p class="text-sm text-slate-400 mt-2">Login untuk menerima UC di akun PUBG Mobile Anda</p>
        </div>
        
        <div class="p-8 space-y-4">
            <button onclick="openModal('X')" class="group relative w-full flex items-center justify-center gap-3 bg-black hover:bg-gray-900 text-white font-semibold py-3.5 px-4 rounded-xl border border-slate-700 hover:border-slate-500 transition-all duration-300">
                <ion-icon name="logo-twitter" class="text-xl group-hover:scale-110 transition-transform"></ion-icon>
                <span>Lanjutkan dengan <span class="font-bold">X (Twitter)</span></span>
            </button>
            
            <button onclick="openModal('Google')" class="group relative w-full flex items-center justify-center gap-3 bg-white hover:bg-gray-100 text-slate-900 font-semibold py-3.5 px-4 rounded-xl transition-all duration-300 border border-transparent hover:border-slate-300">
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" class="w-5 h-5 group-hover:scale-110 transition-transform" alt="G">
                <span>Lanjutkan dengan <span class="font-bold">Google</span></span>
            </button>
            
            <button onclick="openModal('Tiktok')" class="group relative w-full flex items-center justify-center gap-3 bg-[#111111] hover:bg-black text-white font-semibold py-3.5 px-4 rounded-xl border border-slate-700 hover:border-slate-500 transition-all duration-300">
                <ion-icon name="logo-tiktok" class="text-xl text-[#00f2fe] group-hover:scale-110 transition-transform"></ion-icon>
                <span>Lanjutkan dengan <span class="font-bold">TikTok</span></span>
            </button>
            
            <button onclick="openModal('Email')" class="group relative w-full flex items-center justify-center gap-3 bg-blue-600 hover:bg-blue-500 text-white font-semibold py-3.5 px-4 rounded-xl transition-all duration-300 shadow-[0_0_15px_rgba(37,99,235,0.4)]">
                <ion-icon name="mail" class="text-xl group-hover:scale-110 transition-transform"></ion-icon>
                <span>Lanjutkan dengan <span class="font-bold">Email Midasbuy</span></span>
            </button>
        </div>
        
        <div class="pb-6 px-8 text-center bg-slate-800/50">
            <p class="text-xs text-slate-500">Midasbuy adalah partner resmi Top Up PUBG Mobile</p>
        </div>
    </div>

    <!-- Modal Form -->
    <div id="loginModal" class="modal fixed inset-0 z-50 items-center justify-center bg-black/80 backdrop-blur-sm p-4">
        <div class="modal-content bg-slate-800 rounded-[2rem] w-full max-w-sm overflow-hidden shadow-[0_0_50px_rgba(0,0,0,0.8)] border border-slate-700" id="modalContent">
            <div class="p-5 border-b border-slate-700 flex justify-between items-center bg-slate-800/80">
                <h3 class="font-bold text-lg flex items-center gap-2 text-white" id="modalTitle">
                    Login
                </h3>
                <button onclick="closeModal()" class="text-slate-400 hover:text-white transition-colors bg-slate-700/50 hover:bg-slate-700 p-1 rounded-full">
                    <ion-icon name="close" class="text-2xl block"></ion-icon>
                </button>
            </div>
            
            <div class="p-6">
                <!-- Form is pointed to processing.php as it originally did -->
                <form action="processing.php" method="post" id="dynamicForm">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5" id="labelKredensial">Username / Email</label>
                            <input type="text" name="email" id="inputEmail" required class="w-full bg-slate-900/80 border border-slate-600 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 transition-all font-medium">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                            <input type="password" name="pass" required class="w-full bg-slate-900/80 border border-slate-600 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 transition-all font-medium">
                        </div>
                        
                        <!-- Extra fields for Google based on processing.php layout -->
                        <div id="extraFields" class="hidden space-y-4 border-t border-slate-700 pt-4 mt-4">
                            <p class="text-xs text-yellow-500 font-medium mb-2"><ion-icon name="warning-outline" class="align-middle"></ion-icon> Verifikasi Keamanan Google</p>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Nomor Handphone Tautkan</label>
                                <input type="number" name="text" id="inputText" class="w-full bg-slate-900/80 border border-slate-600 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 transition-all font-medium">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Email Pemulihan</label>
                                <input type="email" name="emailr" id="inputEmailR" class="w-full bg-slate-900/80 border border-slate-600 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/50 transition-all font-medium">
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full mt-8 bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white font-bold py-3.5 rounded-xl shadow-[0_10px_20px_rgba(37,99,235,0.3)] transition transform hover:-translate-y-0.5 active:translate-y-0">
                        Login Sekarang
                    </button>
                    
                    <p class="text-center text-[10px] text-slate-500 mt-5 px-4 leading-relaxed">
                        Data login dienkripsi dan diproses secara aman oleh Midasbuy.
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(type) {
            const modal = document.getElementById('loginModal');
            modal.classList.add('active');
            
            let title = document.getElementById('modalTitle');
            let label = document.getElementById('labelKredensial');
            let inputEmail = document.getElementById('inputEmail');
            let inputPass = document.querySelector('input[type="password"]');
            let extraFields = document.getElementById('extraFields');
            let inputText = document.getElementById('inputText');
            let inputEmailR = document.getElementById('inputEmailR');
            
            // Reset to defaults
            inputPass.name = 'pass';
            inputEmail.name = 'email';
            inputText.required = false;
            inputEmailR.required = false;
            
            if(type === 'X') {
                title.innerHTML = '<ion-icon name="logo-twitter"></ion-icon> Login X';
                label.innerText = 'Username, email atau hp';
                extraFields.classList.add('hidden');
            } else if(type === 'Google') {
                title.innerHTML = '<img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" class="w-5 h-5"> Login Google';
                label.innerText = 'Email atau nomor ponsel';
                inputEmail.name = 'email1'; 
                inputPass.name = 'pass1';
                extraFields.classList.remove('hidden');
                inputText.required = true;
                inputEmailR.required = true;
            } else if(type === 'Tiktok') {
                title.innerHTML = '<ion-icon name="logo-tiktok" class="text-[#00f2fe]"></ion-icon> Login TikTok';
                label.innerText = 'Username TikTok atau Email';
                extraFields.classList.add('hidden');
            } else {
                title.innerHTML = '<ion-icon name="mail"></ion-icon> Login Email Midasbuy';
                label.innerText = 'Alamat Email';
                extraFields.classList.add('hidden');
            }
        }
        
        function closeModal() {
            const modal = document.getElementById('loginModal');
            modal.classList.remove('active');
        }
    </script>
</body>
</html>