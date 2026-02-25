<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.5 สร้างรูปดาวแบบพีระมิด - Pastel Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #fef9f9; /* สีขาวนวลติดชมพูเล็กน้อย */
        }
        .star-output {
            line-height: 1.3;
            letter-spacing: 0.15em;
            font-family: 'Courier New', Courier, monospace;
            white-space: pre; /* รักษาช่องว่างให้เท่ากัน */
        }
        /* ตกแต่ง Scrollbar ให้ดูละมุน */
        #resultArea::-webkit-scrollbar {
            height: 6px;
        }
        #resultArea::-webkit-scrollbar-thumb {
            background-color: #ffd3b6;
            border-radius: 10px;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#b8c0ff] text-[#4a4e69] p-4 flex justify-between items-center px-10 shadow-md border-b border-white">
        <div class="flex items-center gap-2">
            <div class="bg-white/50 p-1.5 rounded-lg">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="#4a4e69"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center font-medium opacity-80">
            <a href="#" class="hover:text-white transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer hover:text-white transition">บทเรียน <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-[2rem] shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[450px] border border-pink-50">
            
            <div class="p-10 flex-1 flex flex-col justify-center bg-white">
                <div class="mb-8">
                    <span class="text-pink-300 font-bold text-sm tracking-widest uppercase">Exercise 2.5</span>
                    <h2 class="text-3xl font-bold text-gray-600 mt-1">รูปดาวแบบ</h2>
                    <h2 class="text-3xl font-bold text-[#ffaaa5]">พีระมิด</h2>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-400 mb-2 font-medium ml-1">จำนวนแถวที่ต้องการ (n)</label>
                    <input type="number" id="rowInput" placeholder="ระบุจำนวนชั้น เช่น 5" 
                        class="w-full p-4 border-2 border-[#fff0f0] rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#ffd3b6] bg-[#fff9f9] transition-all text-gray-600">
                </div>

                <div class="flex gap-4">
                    <button onclick="generatePyramid()" class="flex-1 bg-[#ffaaa5] hover:bg-[#ff8b94] text-white py-4 rounded-2xl font-bold transition duration-300 shadow-lg shadow-pink-100">
                        สร้างพีระมิด
                    </button>
                    <button onclick="clearAll()" class="flex-1 bg-[#f1f2f6] hover:bg-[#e1e2e6] text-[#a4b0be] py-4 rounded-2xl font-bold transition duration-300">
                        ล้างค่า
                    </button>
                </div>
                
                <div id="resultArea" class="mt-8 p-6 bg-[#fcf4ff] rounded-2xl hidden border border-[#f3e8ff] overflow-x-auto">
                    <pre id="starOutput" class="star-output text-center text-[#9b59b6] font-bold"></pre>
                </div>
            </div>

            <div class="bg-[#dcedc1] p-10 flex-1 text-[#5d6d4e] flex flex-col justify-center relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/30 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-[#ffaaa5]/20 rounded-full blur-xl"></div>

                <div class="relative z-10">
                    <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                        <span>⭐</span> รายละเอียดโจทย์
                    </h2>
                    <p class="mb-8 leading-relaxed opacity-90">
                        กรอกจำนวนชั้นที่คุณต้องการสร้าง แล้วระบบจะทำการคำนวณการเว้นวรรคและตำแหน่งของดาวให้เป็นรูปทรงพีระมิดที่สมดุล
                    </p>
                    
                    <div class="space-y-4 bg-white/40 p-6 rounded-3xl backdrop-blur-sm border border-white/50">
                        <p class="font-bold text-sm underline tracking-wide">Logic การทำงาน</p>
                        <ul class="space-y-3 text-sm">
                            <li class="flex items-start gap-2">
                                <span class="text-[#ff8b94]">●</span>
                                <span>คำนวณช่องว่าง: <b>(n - ชั้นที่)</b></span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-[#ff8b94]">●</span>
                                <span>จำนวนดาว: <b>(2 * ชั้นที่ - 1)</b></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-[#cbd5e0] text-center py-6 text-sm font-medium">
        © 2024 MIDTERM EXAM ✨ BY JOMKWAN PANTRAKUL
    </footer>

    <script>
        function generatePyramid() {
            const n = parseInt(document.getElementById('rowInput').value);
            const resultArea = document.getElementById('resultArea');
            const starOutput = document.getElementById('starOutput');

            if (isNaN(n) || n < 1) {
                alert("กรุณากรอกจำนวนแถวที่มากกว่า 0 นะจ๊ะ 🌸");
                return;
            }

            let result = "";
            for (let i = 1; i <= n; i++) {
                let spaces = " ".repeat(n - i);
                let stars = "*".repeat(2 * i - 1);
                result += spaces + stars + "\n";
            }

            resultArea.classList.remove('hidden');
            starOutput.textContent = result;
            
            // เพิ่มเอฟเฟกต์การแสดงผลเล็กน้อย
            resultArea.style.animation = "fadeIn 0.5s ease-out";
        }

        function clearAll() {
            document.getElementById('rowInput').value = "";
            document.getElementById('resultArea').classList.add('hidden');
            document.getElementById('starOutput').textContent = "";
        }
    </script>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</body>
</html>