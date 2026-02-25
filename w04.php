<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.4 คำนวณค่าแรงพนักงาน</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #fdf2f8; /* ชมพูอ่อนพาสเทล */
        }
        /* ปรับ Gradient เป็นโทนพาสเทล ม่วง-ชมพู-ส้ม */
        .bg-pastel-gradient { 
            background: linear-gradient(135deg, #ddd6fe 0%, #fbcfe8 50%, #fed7aa 100%); 
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-white/80 backdrop-blur-md text-gray-600 py-4 px-10 flex justify-between items-center shadow-sm sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="bg-pink-300 p-1.5 rounded-lg shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-tight text-pink-500">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-8 text-sm font-medium">
            <a href="#" class="hover:text-pink-400 transition">คำอธิบาย</a>
            <a href="#" class="text-pink-500">การเขียนโปรแกรมแบบมีเงื่อนไข ▾</a>
            <a href="#" class="hover:text-pink-400 transition">เขียนโปรแกรมวนซ้ำ ▾</a>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white/90 backdrop-blur-md rounded-[2.5rem] shadow-xl overflow-hidden max-w-5xl w-full flex flex-col md:flex-row border border-white">
            
            <div class="flex-1 p-10 lg:p-16">
                <h2 class="text-3xl font-bold text-gray-700 mb-10 border-l-8 border-pink-300 pl-4">1.4 คำนวณค่าแรง</h2>
                
                <div class="space-y-8">
                    <div>
                        <label class="block text-gray-500 mb-2 font-medium">จำนวนชั่วโมงทำงาน</label>
                        <input type="number" id="hours" placeholder="กรอกจำนวนชั่วโมง" class="w-full border-2 border-pink-50 rounded-2xl p-4 outline-none focus:border-pink-200 focus:ring-4 focus:ring-pink-100 transition-all bg-pink-50/30 text-gray-600">
                    </div>

                    <div>
                        <label class="block text-gray-500 mb-2 font-medium">ประเภทงาน</label>
                        <div class="relative">
                            <select id="jobType" class="w-full border-2 border-pink-50 rounded-2xl p-4 outline-none focus:border-pink-200 bg-pink-50/30 cursor-pointer appearance-none text-gray-600">
                                <option value="50">งานทั่วไป (50.-)</option>
                                <option value="100">งานพิเศษ (100.-)</option>
                                <option value="150">งานเร่งด่วน (150.-)</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-pink-300">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" /></svg>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <button onclick="calculateWage()" class="flex-1 bg-pink-400 hover:bg-pink-500 text-white font-bold py-4 rounded-2xl shadow-lg shadow-pink-100 transition-all active:scale-95">
                            คำนวณค่าแรง
                        </button>
                        <button onclick="clearForm()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-500 font-bold py-4 rounded-2xl transition-all">
                            ล้างข้อมูล
                        </button>
                    </div>

                    <div id="result" class="mt-8 p-8 bg-gradient-to-br from-pink-50 to-purple-50 rounded-3xl border-2 border-white shadow-inner hidden animate-fade-in text-center">
                        <p class="text-xs uppercase tracking-widest text-pink-400 font-bold mb-2">รายได้สุทธิที่จะได้รับ</p>
                        <p id="totalWage" class="text-5xl font-extrabold text-gray-700"></p>
                    </div>
                </div>
            </div>

            <div class="flex-1 bg-pastel-gradient p-10 lg:p-16 text-gray-700 flex flex-col justify-center relative">
                <div class="absolute top-0 right-0 p-8 opacity-20">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="white"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                </div>

                <h3 class="text-2xl font-bold mb-10 tracking-wide border-b-2 border-white/50 pb-4 inline-block">เงื่อนไขการคำนวณ</h3>
                
                <ul class="space-y-6">
                    <li class="flex items-center gap-4 bg-white/40 p-3 rounded-2xl">
                        <span class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm font-bold text-purple-400">1</span>
                        <span class="font-medium text-gray-600">งานทั่วไป: <b class="text-purple-500 text-xl">50</b> บ./ชม.</span>
                    </li>
                    <li class="flex items-center gap-4 bg-white/40 p-3 rounded-2xl">
                        <span class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm font-bold text-pink-400">2</span>
                        <span class="font-medium text-gray-600">งานพิเศษ: <b class="text-pink-500 text-xl">100</b> บ./ชม.</span>
                    </li>
                    <li class="flex items-center gap-4 bg-white/40 p-3 rounded-2xl">
                        <span class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm font-bold text-orange-400">3</span>
                        <span class="font-medium text-gray-600">งานเร่งด่วน: <b class="text-orange-500 text-xl">150</b> บ./ชม.</span>
                    </li>
                    
                    <li class="mt-8 bg-white/60 p-6 rounded-3xl border border-white shadow-sm italic relative">
                        <p class="text-sm leading-relaxed text-gray-500">
                            <span class="text-pink-400 font-bold">💡 หมายเหตุ:</span><br>
                            หากทำงานเกิน 8 ชั่วโมง ชั่วโมงที่เกินจะได้รับค่าตอบแทนเป็น <span class="text-pink-500 font-bold">1.5 เท่า</span> ของอัตราปกติ
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </main>

    <footer class="bg-white/50 backdrop-blur-sm text-gray-400 py-6 text-center text-xs tracking-widest">
        © 2024 MIDTERM EXAM • DESIGNED BY JOMKWAN PANTRAKUL
    </footer>

    <script>
        function calculateWage() {
            const hours = parseFloat(document.getElementById('hours').value);
            const rate = parseFloat(document.getElementById('jobType').value);
            const resultDiv = document.getElementById('result');
            const totalWageP = document.getElementById('totalWage');

            if (isNaN(hours) || hours <= 0) {
                alert("กรุณากรอกจำนวนชั่วโมงทำงานให้ถูกต้องนะจ๊ะ ✨");
                return;
            }

            let total = 0;
            if (hours <= 8) {
                total = hours * rate;
            } else {
                const normalHours = 8;
                const otHours = hours - 8;
                total = (normalHours * rate) + (otHours * rate * 1.5);
            }

            resultDiv.classList.remove('hidden');
            totalWageP.innerText = total.toLocaleString() + " บาท";
        }

        function clearForm() {
            document.getElementById('hours').value = '';
            document.getElementById('jobType').selectedIndex = 0;
            document.getElementById('result').classList.add('hidden');
        }
    </script>
</body>
</html>