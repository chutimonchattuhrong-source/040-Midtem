<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.1 คำนวณเงินเดือนพนักงาน</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #fdf2f8; }
    </style>
</head>
<body class="min-h-screen">

    <nav class="bg-white/80 backdrop-blur-sm text-gray-700 p-4 flex justify-between items-center px-10 shadow-sm">
        <div class="flex items-center gap-2">
            <div class="bg-pink-300 p-1 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
            </div>
            <span class="text-xl font-bold uppercase text-gray-800">สอบกลางภาค</span>
        </div>
        <div class="flex gap-6 text-sm font-medium">
            <a href="index.php" class="hover:text-pink-500">คำอธิบาย</a>
            <a href="#" class="text-pink-500">การเขียนโปรแกรมแบบมีเงื่อนไข ▾</a>
            <a href="#" class="hover:text-blue-500">เขียนโปรแกรมวนซ้ำ ▾</a>
        </div>
    </nav>

    <div class="flex justify-center items-center mt-20 px-4">
        <div class="flex flex-col md:flex-row bg-white rounded-3xl shadow-xl overflow-hidden max-w-4xl w-full border border-pink-100">
            
            <div class="p-10 flex-1">
                <h2 class="text-2xl font-bold mb-6 text-gray-700">1.1 คำนวณเงินเดือนพนักงาน</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-500 mb-1 text-sm">ชื่อพนักงาน</label>
                        <input type="text" id="name" placeholder="กรอกชื่อพนักงาน" class="w-full border border-pink-100 rounded-xl p-3 focus:ring-2 focus:ring-pink-200 outline-none bg-pink-50/30">
                    </div>

                    <div>
                        <label class="block text-gray-500 mb-1 text-sm">จำนวนชั่วโมงทำงาน</label>
                        <input type="number" id="hours" placeholder="เช่น 170" class="w-full border border-pink-100 rounded-xl p-3 focus:ring-2 focus:ring-pink-200 outline-none bg-pink-50/30">
                    </div>

                    <div>
                        <label class="block text-gray-500 mb-1 text-sm">ตำแหน่งพนักงาน</label>
                        <select id="position" class="w-full border border-pink-100 rounded-xl p-3 focus:ring-2 focus:ring-pink-200 outline-none bg-pink-50/30">
                            <option value="100">ปฏิบัติการ</option>
                            <option value="200">หัวหน้างาน</option>
                            <option value="300">ผู้จัดการ</option>
                        </select>
                    </div>

                    <div class="flex gap-4 mt-8">
                        <button onclick="calculateSalary()" class="bg-pink-400 hover:bg-pink-500 text-white font-bold py-3 px-8 rounded-xl transition duration-300 shadow-md shadow-pink-200">
                            คำนวณเงินเดือน
                        </button>
                        <button onclick="clearForm()" class="bg-gray-100 hover:bg-gray-200 text-gray-500 font-bold py-3 px-8 rounded-xl transition duration-300">
                            เคลียร์ผลลัพธ์
                        </button>
                    </div>

                    <div id="result" class="mt-6 p-5 bg-pink-50 rounded-2xl border-l-4 border-pink-300 hidden">
                        </div>
                </div>
            </div>

            <div class="bg-[#ffd8be] p-10 flex-1 text-gray-700 flex flex-col justify-center">
                <div class="bg-white/40 p-8 rounded-3xl border border-white/50 shadow-inner">
                    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">กติกาการคำนวณ</h2>
                    <p class="mb-4 text-sm leading-relaxed">
                        โปรแกรมจะรับค่าจากช่อง input และ dropdown เพื่อคำนวณเงินเดือนตามเรตตำแหน่ง:
                    </p>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-pink-400 rounded-full"></span> ปฏิบัติการ: 100 บาท/ชม.
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-pink-400 rounded-full"></span> หัวหน้างาน: 200 บาท/ชม.
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-pink-400 rounded-full"></span> ผู้จัดการ: 300 บาท/ชม.
                        </li>
                        <li class="mt-4 p-3 bg-white/50 rounded-lg text-xs border border-white">
                             พิเศษ! หากเกิน 160 ชม. ชม.ที่เกินคิดเป็น 1.5 เท่า
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function calculateSalary() {
            const name = document.getElementById('name').value;
            const hours = parseFloat(document.getElementById('hours').value);
            const rate = parseFloat(document.getElementById('position').value);
            const resultDiv = document.getElementById('result');

            if (!name || isNaN(hours)) {
                alert("กรุณากรอกข้อมูลให้ครบถ้วนนะจ๊ะ");
                return;
            }

            let totalSalary = 0;
            let overtimeHours = 0;

            if (hours <= 160) {
                totalSalary = hours * rate;
            } else {
                overtimeHours = hours - 160;
                totalSalary = (160 * rate) + (overtimeHours * rate * 1.5);
            }

            resultDiv.classList.remove('hidden');
            resultDiv.innerHTML = `
                <p class="font-bold text-gray-700">คุณ ${name}</p>
                <p class="text-sm">เงินเดือนสุทธิ: <span class="text-2xl text-pink-500 font-bold">${totalSalary.toLocaleString()}</span> บาท</p>
                ${overtimeHours > 0 ? `<p class="text-xs text-blue-400">✨ รวมค่าล่วงเวลา ${overtimeHours} ชม. แล้ว ✨</p>` : ''}
            `;
        }

        function clearForm() {
            document.getElementById('name').value = '';
            document.getElementById('hours').value = '';
            document.getElementById('position').selectedIndex = 0;
            document.getElementById('result').classList.add('hidden');
        }
    </script>
</body>
</html>