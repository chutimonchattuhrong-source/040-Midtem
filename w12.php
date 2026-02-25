<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.6 คำนวณเลขยกกำลัง - Pastel Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #fef9f9; 
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#dcd6f7] text-[#4a4e69] p-4 flex justify-between items-center px-10 shadow-sm border-b border-white">
        <div class="flex items-center gap-2">
            <div class="bg-white/50 p-1.5 rounded-lg">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="#4a4e69"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center font-medium opacity-80">
            <a href="#" class="hover:text-pink-500 transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer">บทเรียน <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-[2rem] shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[450px] border border-pink-50">
            
            <div class="p-10 flex-1 flex flex-col justify-center bg-white">
                <div class="mb-8">
                    <span class="text-pink-300 font-bold text-sm tracking-widest uppercase">Exercise 2.6</span>
                    <h2 class="text-3xl font-bold text-gray-600 mt-1">คำนวณ</h2>
                    <h2 class="text-3xl font-bold text-[#ffaaa5]">เลขยกกำลัง</h2>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-400 mb-1 text-sm font-medium ml-1">ฐาน (Base)</label>
                        <input type="number" id="baseInput" placeholder="กรอกฐาน เช่น 2" 
                            class="w-full p-4 border-2 border-[#fff0f0] rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#ffd3b6] bg-[#fff9f9] transition-all text-gray-600">
                    </div>

                    <div>
                        <label class="block text-gray-400 mb-1 text-sm font-medium ml-1">เลขชี้กำลัง (Exponent)</label>
                        <input type="number" id="expInput" placeholder="กรอกเลขชี้กำลัง เช่น 3" 
                            class="w-full p-4 border-2 border-[#fff0f0] rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#ffd3b6] bg-[#fff9f9] transition-all text-gray-600">
                    </div>
                </div>

                <div class="flex gap-4 mt-8">
                    <button onclick="calculatePower()" class="flex-1 bg-[#ffaaa5] hover:bg-[#ff8b94] text-white py-4 rounded-2xl font-bold transition duration-300 shadow-lg shadow-pink-100">
                        คำนวณผลลัพธ์
                    </button>
                    <button onclick="clearForm()" class="flex-1 bg-[#f1f2f6] hover:bg-[#e1e2e6] text-[#a4b0be] py-4 rounded-2xl font-bold transition duration-300">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultArea" class="mt-8 p-4 bg-[#fcf4ff] rounded-2xl hidden border border-[#f3e8ff] text-center">
                    <span class="text-gray-500 text-sm block mb-1">ผลลัพธ์ที่ได้คือ</span>
                    <span id="resultText" class="text-2xl font-bold text-[#9b59b6]"></span>
                </div>
            </div>

            <div class="bg-[#dcedc1] p-10 flex-1 text-[#5d6d4e] flex flex-col justify-center relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/30 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-[#ffaaa5]/20 rounded-full blur-xl"></div>

                <div class="relative z-10">
                    <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                        <span>💡</span> วิธีการคำนวณ
                    </h2>
                    <p class="mb-8 leading-relaxed opacity-90">
                        โปรแกรมจะประมวลผลโดยการวนลูป (Loop) คูณตัวเลขฐานซ้ำกันตามจำนวนเลขชี้กำลัง
                    </p>
                    
                    <div class="space-y-4 bg-white/40 p-6 rounded-3xl backdrop-blur-sm border border-white/50">
                        <div class="flex items-start gap-3">
                            <div class="mt-1 bg-[#ff8b94] w-2 h-2 rounded-full"></div>
                            <p class="text-sm"><b>กรณีเป็นบวก:</b> คูณฐานเพิ่มเข้าไปเรื่อยๆ</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 bg-[#ff8b94] w-2 h-2 rounded-full"></div>
                            <p class="text-sm"><b>กรณีเป็นลบ:</b> นำ 1 มาหารด้วยผลคูณที่ได้ (1/x)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-[#cbd5e0] text-center py-6 text-sm font-medium">
        © 2024 MIDTERM EXAM ✨ BY JOMKWAN PANTRAKUL
    </footer>

    <script>
        function calculatePower() {
            const base = parseFloat(document.getElementById('baseInput').value);
            const exp = parseInt(document.getElementById('expInput').value);
            const resultArea = document.getElementById('resultArea');
            const resultText = document.getElementById('resultText');

            if (isNaN(base) || isNaN(exp)) {
                alert("กรุณากรอกข้อมูลให้ครบถ้วนนะจ๊ะ 🌸");
                return;
            }

            let result = 1;
            const absoluteExp = Math.abs(exp);

            for (let i = 0; i < absoluteExp; i++) {
                result *= base;
            }

            if (exp < 0) {
                result = 1 / result;
            }

            resultArea.classList.remove('hidden');
            // กำหนดทศนิยม 4 ตำแหน่งหากเป็นเลขชี้กำลังติดลบเพื่อให้เห็นค่าชัดเจน
            resultText.innerText = exp < 0 ? result.toFixed(4) : result.toLocaleString();
            
            // เพิ่ม Animation
            resultArea.style.animation = "fadeInUp 0.5s ease-out";
        }

        function clearForm() {
            document.getElementById('baseInput').value = "";
            document.getElementById('expInput').value = "";
            document.getElementById('resultArea').classList.add('hidden');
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