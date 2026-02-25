<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.3 สูตรคูณ - Pastel Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #f0fdf4; /* ภูมิหลังเขียวมิ้นต์อ่อนมากๆ */
        }
        /* สไตล์ตารางสูตรคูณเพิ่มเติม */
        .multiplication-row:nth-child(even) { background-color: #fdf2f8; } /* แถวคู่สีชมพูอ่อน */
        .multiplication-row:nth-child(odd) { background-color: #ffffff; }
        
        /* Custom Scrollbar สำหรับตาราง */
        #tableBody::-webkit-scrollbar {
            width: 6px;
        }
        #tableBody::-webkit-scrollbar-thumb {
            background-color: #d1fae5;
            border-radius: 10px;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#a7f3d0] text-[#065f46] p-4 flex justify-between items-center px-10 shadow-sm">
        <div class="flex items-center gap-2">
            <div class="bg-white p-1.5 rounded-lg shadow-sm">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="#10b981"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center font-medium">
            <a href="#" class="hover:text-emerald-700 transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer hover:text-emerald-700">การเขียนโปรแกรมแบบมีเงื่อนไข <span>▼</span></div>
            <div class="flex items-center gap-1 cursor-pointer hover:text-emerald-700">เขียนโปรแกรมวนซ้ำ <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white rounded-[2rem] shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[450px] border border-emerald-100">
            
            <div class="p-10 flex-1 flex flex-col justify-center bg-white">
                <h2 class="text-2xl font-bold mb-6 text-[#10b981] flex items-center gap-2">
                    <span class="text-3xl">✨</span> 2.3 สูตรคูณ
                </h2>
                <div class="mb-6">
                    <label class="block text-gray-500 mb-2 font-medium">กรอกแม่สูตรคูณที่ต้องการ</label>
                    <input type="number" id="multiplierInput" placeholder="เช่น 2, 5, 12" 
                        class="w-full p-4 border-2 border-[#ecfdf5] rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#6ee7b7] bg-[#f9fdfb] transition-all text-gray-600">
                </div>
                <div class="flex gap-4">
                    <button onclick="generateTable()" class="flex-1 bg-[#6ee7b7] hover:bg-[#34d399] text-white py-3.5 rounded-2xl font-bold transition duration-300 shadow-lg shadow-emerald-100">
                        แสดงสูตรคูณ
                    </button>
                    <button onclick="resetTable()" class="flex-1 bg-[#f3f4f6] hover:bg-[#e5e7eb] text-[#6b7280] py-3.5 rounded-2xl font-bold transition duration-300">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultContainer" class="mt-8 hidden overflow-hidden rounded-2xl border border-emerald-50 shadow-inner">
                    <div class="bg-[#d1fae5] text-[#065f46] text-center py-3 font-bold" id="resultHeader"></div>
                    <div id="tableBody" class="max-h-64 overflow-y-auto">
                        </div>
                </div>
            </div>

            <div class="bg-[#fbcfe8] p-10 flex-1 text-[#9d174d] flex flex-col justify-center relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-white opacity-30 rounded-full"></div>
                <div class="absolute -bottom-10 -left-10 w-24 h-24 bg-white opacity-30 rounded-full"></div>

                <div class="relative z-10">
                    <h2 class="text-2xl font-bold mb-6 text-center">รายละเอียดโจทย์ 📝</h2>
                    <p class="mb-6 text-center leading-relaxed opacity-90">
                        ป้อนตัวเลขเพื่อสร้างตารางสูตรคูณ<br>ตั้งแต่คูณด้วย 1 จนถึง 12
                    </p>
                    <div class="bg-white/40 p-6 rounded-2xl backdrop-blur-sm border border-white/50">
                        <p class="font-bold mb-3 underline">เงื่อนไขการทำงาน</p>
                        <ul class="space-y-3 text-sm list-none">
                            <li class="flex items-center gap-2">
                                <span class="bg-white rounded-full w-5 h-5 flex items-center justify-center text-[10px]">🌸</span>
                                ใช้คำสั่ง Loop เพื่อวนซ้ำ 12 รอบ
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="bg-white rounded-full w-5 h-5 flex items-center justify-center text-[10px]">🌸</span>
                                แสดงผลลัพธ์การคูณที่ถูกต้อง
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="bg-white rounded-full w-5 h-5 flex items-center justify-center text-[10px]">🌸</span>
                                จัดรูปแบบตารางให้สวยงาม
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white text-[#94a3b8] text-center py-5 text-sm font-medium border-t border-emerald-50">
        © 2024 ข้อสอบกลางภาค ✨ สงวนลิขสิทธิ์ จอมขวัญ แป้นตระกูล
    </footer>

    <script>
        function generateTable() {
            const num = parseInt(document.getElementById('multiplierInput').value);
            const container = document.getElementById('resultContainer');
            const tableBody = document.getElementById('tableBody');
            const header = document.getElementById('resultHeader');

            if (isNaN(num)) {
                alert("กรุณากรอกแม่สูตรคูณเป็นตัวเลขก่อนนะคะ 😊");
                return;
            }

            // ตั้งค่า Header และล้างข้อมูลเก่า
            header.innerText = `แม่สูตรคูณแม่ ${num}`;
            tableBody.innerHTML = '';
            container.classList.remove('hidden');

            // วนลูปสร้างสูตรคูณ 1-12 (แก้ไข i <= 12 และ i++)
            for (let i = 1; i <= 12; i++) {
                const row = document.createElement('div');
                row.className = 'multiplication-row flex justify-between px-10 py-3 border-b border-emerald-50 text-gray-600 transition-colors hover:bg-emerald-50';
                row.innerHTML = `
                    <span class="font-medium">${num} × ${i}</span>
                    <span class="font-bold text-[#10b981]">= ${num * i}</span>
                `;
                tableBody.appendChild(row);
            }
        }

        function resetTable() {
            document.getElementById('multiplierInput').value = "";
            document.getElementById('resultContainer').classList.add('hidden');
        }
    </script>
</body>
</html>