<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.4 สร้างรูปแบบตัวเลขสามเหลี่ยม - Pastel Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #f8fafc;
        }
        .triangle-output {
            line-height: 1.6;
            letter-spacing: 0.3em;
        }
        /* ตกแต่ง Scrollbar สำหรับส่วนแสดงผล */
        #resultArea::-webkit-scrollbar {
            width: 6px;
        }
        #resultArea::-webkit-scrollbar-thumb {
            background-color: #ddd6fe;
            border-radius: 10px;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#9381ff] text-white p-4 flex justify-between items-center px-10 shadow-md">
        <div class="flex items-center gap-2">
            <div class="bg-white/20 p-1.5 rounded-lg backdrop-blur-sm">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center font-light text-purple-100">
            <a href="#" class="hover:text-white transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer hover:text-white transition">การเขียนโปรแกรมแบบมีเงื่อนไข <span>▼</span></div>
            <div class="flex items-center gap-1 cursor-pointer hover:text-white transition">เขียนโปรแกรมวนซ้ำ <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-[2.5rem] shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[450px] border border-purple-50">
            
            <div class="p-10 flex-1 flex flex-col justify-center">
                <div class="mb-8">
                    <span class="text-purple-400 font-bold text-sm tracking-widest uppercase">Exercise 2.4</span>
                    <h2 class="text-3xl font-bold text-gray-700 mt-1">สร้างรูปแบบตัวเลข</h2>
                    <h2 class="text-3xl font-bold text-[#b8c0ff]">สามเหลี่ยม</h2>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-500 mb-2 font-medium ml-1">จำนวนแถวที่ต้องการ (n)</label>
                    <input type="number" id="rowsInput" placeholder="กรอกตัวเลข เช่น 5" 
                        class="w-full p-4 border-2 border-[#f1f5f9] rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#b8c0ff] bg-[#f8fafc] transition-all text-gray-600 placeholder:text-gray-300">
                </div>

                <div class="flex gap-4">
                    <button onclick="generateTriangle()" class="flex-1 bg-[#b8c0ff] hover:bg-[#a2aae2] text-white py-4 rounded-2xl font-bold transition duration-300 shadow-lg shadow-indigo-100">
                        ประมวลผล
                    </button>
                    <button onclick="resetForm()" class="flex-1 bg-[#f1f5f9] hover:bg-[#e2e8f0] text-[#94a3b8] py-4 rounded-2xl font-bold transition duration-300">
                        ล้างค่า
                    </button>
                </div>
                
                <div id="resultArea" class="mt-8 p-6 bg-[#f5f3ff] rounded-2xl hidden border border-[#ddd6fe] max-h-48 overflow-y-auto">
                    <pre id="triangleOutput" class="triangle-output text-center font-mono text-xl text-[#7c3aed]"></pre>
                </div>
            </div>

            <div class="bg-[#c1f2e8] p-10 flex-1 text-[#2d6a4f] flex flex-col justify-center relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/30 rounded-full"></div>
                <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-white/20 rounded-full"></div>

                <div class="relative z-10">
                    <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                        <span>💡</span> รายละเอียดโจทย์
                    </h2>
                    <p class="mb-8 leading-relaxed opacity-80">
                        โปรแกรมจะรับค่าจำนวนเต็ม (n) และทำการสร้างรูปสามเหลี่ยมมุมฉากโดยใช้ตัวเลขเรียงลำดับในแต่ละบรรทัด
                    </p>
                    
                    <div class="space-y-4 bg-white/40 p-6 rounded-3xl backdrop-blur-sm border border-white/50">
                        <p class="font-bold text-sm underline tracking-wide">เงื่อนไขการทำงาน</p>
                        <ul class="space-y-3 text-sm">
                            <li class="flex items-start gap-2">
                                <span class="mt-1">✨</span>
                                <span>ใช้ <b>Nested Loop</b> (ลูปซ้อนลูป) ในการจัดการแถวและคอลัมน์</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1">✨</span>
                                <span>แถวที่ i จะต้องแสดงตัวเลข 1 ถึง i</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-[#94a3b8] text-center py-6 text-sm font-medium">
        © 2024 ข้อสอบกลางภาค ✨ สงวนลิขสิทธิ์ จอมขวัญ แป้นตระกูล
    </footer>

    <script>
        function generateTriangle() {
            const n = parseInt(document.getElementById('rowsInput').value);
            const resultArea = document.getElementById('resultArea');
            const triangleOutput = document.getElementById('triangleOutput');

            if (isNaN(n) || n < 1) {
                alert("กรุณากรอกจำนวนแถวที่มากกว่า 0 นะคะ 😊");
                return;
            }

            let pattern = "";
            for (let i = 1; i <= n; i++) {
                let row = "";
                for (let j = 1; j <= i; j++) {
                    row += j + " ";
                }
                pattern += row.trim() + "\n";
            }

            resultArea.classList.remove('hidden');
            // เพิ่ม Animation เล็กน้อยตอนแสดงผล
            resultArea.style.opacity = 0;
            setTimeout(() => {
                resultArea.style.transition = "opacity 0.5s";
                resultArea.style.opacity = 1;
                triangleOutput.innerText = pattern;
            }, 10);
        }

        function resetForm() {
            document.getElementById('rowsInput').value = "";
            document.getElementById('resultArea').classList.add('hidden');
        }
    </script>
</body>
</html>