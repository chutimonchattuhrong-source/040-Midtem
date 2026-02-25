<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.6 เช็คเลขคู่หรือเลขคี่</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #f0f9ff; /* พื้นหลังสีฟ้าพาสเทลจางๆ */
        }
        .pastel-gradient {
            background: linear-gradient(135deg, #ffc9c9 0%, #ffecd2 100%); /* ไล่เฉดชมพู-ส้มพาสเทล */
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#74b9ff] text-white p-4 flex justify-between items-center px-10 shadow-md">
        <div class="flex items-center gap-2">
            <div class="bg-white/30 p-1 rounded-lg backdrop-blur-sm">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center font-light">
            <a href="#" class="hover:text-blue-100 transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer hover:text-blue-100">การเขียนโปรแกรมแบบมีเงื่อนไข <span class="text-xs">▼</span></div>
            <div class="flex items-center gap-1 cursor-pointer hover:text-blue-100">เขียนโปรแกรมวนซ้ำ <span class="text-xs">▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-100 flex flex-col md:flex-row max-w-4xl w-full overflow-hidden border border-white">
            
            <div class="p-10 flex-1">
                <h2 class="text-2xl font-bold mb-6 text-gray-600 flex items-center gap-2">
                    <span class="w-2 h-8 bg-[#a29bfe] rounded-full"></span> 
                    1.6 เช็คเลขคู่หรือเลขคี่
                </h2>
                <div class="mb-6">
                    <label class="block text-gray-500 mb-2 ml-1">กรอกตัวเลขที่ต้องการ</label>
                    <input type="number" id="numberInput" placeholder="ตัวอย่าง: 10" 
                        class="w-full p-4 border-2 border-purple-50 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#fab1a0] bg-[#fdfbff] text-gray-600 transition-all">
                </div>
                <div class="flex gap-4">
                    <button onclick="checkNumber()" class="flex-1 bg-[#55efc4] hover:bg-[#00b894] text-white py-3 rounded-2xl font-bold transition duration-300 shadow-lg shadow-green-100">
                        ตรวจสอบ
                    </button>
                    <button onclick="clearForm()" class="flex-1 bg-[#dfe6e9] hover:bg-[#b2bec3] text-[#636e72] py-3 rounded-2xl font-bold transition duration-300">
                        ล้างข้อมูล
                    </button>
                </div>
                <div id="resultArea" class="mt-8 p-4 rounded-2xl text-center text-xl font-bold transition-all duration-500"></div>
            </div>

            <div class="pastel-gradient p-10 flex-1 text-gray-700 flex flex-col justify-center border-l border-white/50">
                <div class="bg-white/40 p-6 rounded-3xl backdrop-blur-sm border border-white/30">
                    <h2 class="text-2xl font-bold mb-4 text-center text-gray-800">Tips ✨</h2>
                    <p class="mb-4 text-center opacity-90">เราจะใช้การ "หารเอาเศษ" (Modulo) เพื่อแยกประเภทตัวเลข:</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 bg-white/50 p-2 rounded-xl">
                            <span class="bg-[#55efc4] w-2 h-2 rounded-full"></span>
                            <span><b>เลขคู่:</b> หารด้วย 2 แล้วเหลือเศษ <b>0</b></span>
                        </li>
                        <li class="flex items-center gap-2 bg-white/50 p-2 rounded-xl">
                            <span class="bg-[#ff7675] w-2 h-2 rounded-full"></span>
                            <span><b>เลขคี่:</b> หารด้วย 2 แล้วเหลือเศษ <b>1</b></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white text-gray-400 text-center py-4 text-xs border-t border-gray-100">
        © 2024 ข้อสอบกลางภาค • สงวนลิขสิทธิ์ จอมขวัญ แป้นตระกูล
    </footer>

    <script>
        function checkNumber() {
            const input = document.getElementById('numberInput').value;
            const resultArea = document.getElementById('resultArea');
            
            if (input === "") {
                alert("อย่าลืมกรอกตัวเลขก่อนนะคะ 😊");
                return;
            }

            const num = parseInt(input);
            if (num % 2 === 0) {
                resultArea.innerText = `เลข ${num} คือ : เลขคู่ 🟢`;
                resultArea.className = "mt-8 p-4 rounded-2xl text-center text-xl font-bold text-[#00b894] bg-[#e6fff9] border-2 border-[#55efc4]";
            } else {
                resultArea.innerText = `เลข ${num} คือ : เลขคี่ 🔴`;
                resultArea.className = "mt-8 p-4 rounded-2xl text-center text-xl font-bold text-[#d63031] bg-[#fff0f0] border-2 border-[#ff7675]";
            }
        }

        function clearForm() {
            document.getElementById('numberInput').value = "";
            const resultArea = document.getElementById('resultArea');
            resultArea.innerText = "";
            resultArea.className = "mt-8 text-center text-xl font-bold";
        }
    </script>
</body>
</html>