<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.7 ค้นหาจำนวนเฉพาะ - Pastel Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #fffaf0; /* สีครีมนวล */
        }
        .pastel-shadow {
            box-shadow: 0 10px 25px -5px rgba(255, 183, 178, 0.3);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#b2e2f2] text-[#4a5568] p-4 flex justify-between items-center px-10 shadow-sm border-b-2 border-white">
        <div class="flex items-center gap-2">
            <div class="bg-white/60 p-1.5 rounded-lg">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="#4a5568"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider opacity-80">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center font-medium opacity-70">
            <a href="#" class="hover:text-pink-500 transition">หน้าหลัก</a>
            <div class="flex items-center gap-1 cursor-pointer">บทเรียน <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-[2rem] overflow-hidden flex flex-col md:flex-row max-w-4xl w-full border border-pink-100 pastel-shadow">
            
            <div class="p-10 flex-1 flex flex-col justify-center bg-white">
                <div class="mb-8">
                    <span class="text-orange-300 font-bold text-sm tracking-widest uppercase">Exercise 2.7</span>
                    <h2 class="text-3xl font-bold text-gray-600 mt-1">ค้นหา</h2>
                    <h2 class="text-3xl font-bold text-[#ffb7b2]">จำนวนเฉพาะ</h2>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-400 mb-1 text-sm font-medium ml-1">ช่วงเริ่มต้น (Start)</label>
                        <input type="number" id="startInput" placeholder="กรอกเลขเริ่มต้น" 
                            class="w-full p-4 border-2 border-[#fff5f5] rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#ffeadb] bg-[#fffaf5] transition-all text-gray-600">
                    </div>

                    <div>
                        <label class="block text-gray-400 mb-1 text-sm font-medium ml-1">ช่วงสิ้นสุด (End)</label>
                        <input type="number" id="endInput" placeholder="กรอกเลขสิ้นสุด" 
                            class="w-full p-4 border-2 border-[#fff5f5] rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#ffeadb] bg-[#fffaf5] transition-all text-gray-600">
                    </div>
                </div>

                <div class="flex gap-4 mt-8">
                    <button onclick="findPrimes()" class="flex-1 bg-[#ffccac] hover:bg-[#ffb38a] text-white py-4 rounded-2xl font-bold transition duration-300 shadow-md">
                        เริ่มค้นหา ✨
                    </button>
                    <button onclick="clearForm()" class="flex-1 bg-[#f1f2f6] hover:bg-[#e1e2e6] text-[#a4b0be] py-4 rounded-2xl font-bold transition duration-300">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultArea" class="mt-8 p-5 bg-[#fff4ec] rounded-2xl hidden border border-[#ffeadb]">
                    <p class="text-[#e67e22] font-bold text-sm mb-2 flex items-center gap-2">
                        <span>🔍</span> พบจำนวนเฉพาะ ดังนี้:
                    </p>
                    <div id="primeList" class="text-gray-600 break-words font-medium leading-relaxed"></div>
                </div>
            </div>

            <div class="bg-[#c5e1a5] p-10 flex-1 text-[#556b2f] flex flex-col justify-center relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/20 rounded-full blur-2xl"></div>
                
                <div class="relative z-10">
                    <h2 class="text-2xl font-bold mb-6">จำนวนเฉพาะคืออะไร?</h2>
                    <p class="mb-8 leading-relaxed opacity-90">
                        คือตัวเลขที่มากกว่า 1 และมีความพิเศษตรงที่ไม่มีเลขตัวไหนมาหารมันลงตัวได้เลย นอกจาก <b>1 และตัวมันเอง</b> เท่านั้น
                    </p>
                    
                    <div class="space-y-4 bg-white/40 p-6 rounded-3xl backdrop-blur-sm border border-white/50">
                        <div class="flex items-start gap-3">
                            <div class="mt-1.5 bg-[#ffb7b2] w-2 h-2 rounded-full"></div>
                            <p class="text-sm italic">ตัวอย่างเช่น: 2, 3, 5, 7, 11, 13...</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1.5 bg-[#ffb7b2] w-2 h-2 rounded-full"></div>
                            <p class="text-sm">โปรแกรมจะทำการตรวจสอบตัวเลขทีละตัวในช่วงที่คุณกำหนด</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-[#cbd5e0] text-center py-6 text-sm font-medium">
        © 2024 MIDTERM EXAM 🌷 BY JOMKWAN PANTRAKUL
    </footer>

    <script>
        function isPrime(num) {
            if (num <= 1) return false;
            for (let i = 2; i <= Math.sqrt(num); i++) {
                if (num % i === 0) return false;
            }
            return true;
        }

        function findPrimes() {
            const startInput = document.getElementById('startInput').value;
            const endInput = document.getElementById('endInput').value;
            const resultArea = document.getElementById('resultArea');
            const primeList = document.getElementById('primeList');

            if (startInput === "" || endInput === "") {
                alert("กรุณากรอกตัวเลขให้ครบถ้วนนะจ๊ะ 🌸");
                return;
            }

            const start = parseInt(startInput);
            const end = parseInt(endInput);
            let primes = [];
            
            const min = Math.min(start, end);
            const max = Math.max(start, end);

            for (let i = min; i <= max; i++) {
                if (isPrime(i)) {
                    primes.push(i);
                }
            }

            resultArea.classList.remove('hidden');
            resultArea.style.animation = "fadeInUp 0.5s ease-out";

            if (primes.length > 0) {
                primeList.innerText = primes.join(', ');
            } else {
                primeList.innerText = "ไม่พบจำนวนเฉพาะในช่วงตัวเลขนี้เลย 🍃";
            }
        }

        function clearForm() {
            document.getElementById('startInput').value = "";
            document.getElementById('endInput').value = "";
            document.getElementById('resultArea').classList.add('hidden');
            document.getElementById('primeList').innerText = "";
        }
    </script>

    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</body>
</html>