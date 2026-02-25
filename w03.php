<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.3 คำนวณค่าไฟฟ้า - Pastel Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ปรับพื้นหลังหลักให้เป็นสีครีม/ฟ้าอ่อนพาสเทล */
        body { font-family: 'Kanit', sans-serif; background-color: #f0f9ff; }
        
        /* ปรับ Gradient ด้านขวาให้เป็นโทนส้ม-เหลืองพาสเทลละมุนๆ */
        .bg-pastel-orange { background: linear-gradient(135deg, #ffedca 0%, #ffd194 100%); }
        
        .custom-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 1rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-white/70 backdrop-blur-md text-gray-700 py-4 px-10 flex justify-between items-center shadow-sm sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="bg-blue-300 p-1.5 rounded-lg shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-tight text-gray-800">Midterm Exam</span>
        </div>
        <div class="hidden md:flex gap-8 text-sm font-medium">
            <a href="index.php" class="hover:text-blue-400 transition">หน้าหลัก</a>
            <a href="#" class="text-blue-500 border-b-2 border-blue-300 pb-1">การเขียนโปรแกรมแบบมีเงื่อนไข</a>
            <a href="#" class="hover:text-blue-400 transition">เขียนโปรแกรมวนซ้ำ</a>
        </div>
    </nav>

    <div class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-blue-100/50 overflow-hidden max-w-5xl w-full flex flex-col md:flex-row border border-white">
            
            <div class="flex-1 p-10 lg:p-14">
                <h2 class="text-3xl font-bold text-gray-700 mb-8 border-l-8 border-blue-300 pl-4">คำนวณค่าไฟฟ้า</h2>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-gray-500 mb-2 ml-1 font-medium">จำนวนหน่วยไฟฟ้า</label>
                        <input type="number" id="units" placeholder="0.00" class="w-full border-2 border-blue-50 rounded-2xl p-4 outline-none focus:border-blue-200 focus:ring-4 focus:ring-blue-50 transition-all bg-gray-50/50 text-gray-700">
                    </div>

                    <div>
                        <label class="block text-gray-500 mb-2 ml-1 font-medium">ประเภทผู้ใช้ไฟฟ้า</label>
                        <select id="userType" class="w-full border-2 border-blue-50 rounded-2xl p-4 outline-none focus:border-blue-200 bg-gray-50/50 cursor-pointer appearance-none custom-select text-gray-700">
                            <option value="home">🏠 บ้านอยู่อาศัย</option>
                            <option value="business">🏢 ร้านค้า/ธุรกิจ</option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button onclick="calculateElectric()" class="flex-[1.5] bg-pink-400 hover:bg-pink-500 text-white font-bold py-4 rounded-2xl shadow-lg shadow-pink-100 transition-all active:scale-95 text-lg">
                            คำนวณค่าไฟ
                        </button>
                        <button onclick="clearForm()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-500 font-bold py-4 rounded-2xl transition-all text-lg">
                            ล้างค่า
                        </button>
                    </div>

                    <div id="result" class="mt-8 p-6 bg-emerald-50 rounded-3xl space-y-1 hidden border border-emerald-100">
                        <p class="text-emerald-700 font-medium">✨ ผลการคำนวณ ✨</p>
                        <p class="text-lg text-emerald-800">ประเภท: <span id="resUserType" class="font-bold"></span></p>
                        <p class="text-lg text-emerald-800">หน่วยที่ใช้: <span id="resUnits" class="font-bold"></span> หน่วย</p>
                        <hr class="border-emerald-100 my-2">
                        <p class="text-xl text-emerald-900 font-bold">ยอดที่ต้องชำระ: <span id="totalPrice" class="text-2xl text-pink-500"></span> บาท</p>
                    </div>
                </div>
            </div>

            <div class="flex-1 bg-pastel-orange p-10 lg:p-14 text-gray-700 flex flex-col justify-center">
                <h3 class="text-2xl font-bold mb-8 flex items-center gap-2">
                    <span class="bg-white/50 p-2 rounded-full">💡</span>
                    อัตราค่าบริการ
                </h3>
                
                <div class="space-y-8">
                    <section class="bg-white/40 p-5 rounded-2xl backdrop-blur-sm border border-white/50">
                        <h4 class="font-bold text-lg mb-3 text-orange-800">บ้านอยู่อาศัย</h4>
                        <ul class="space-y-1.5 text-md opacity-90 ml-2 font-medium">
                            <li class="flex justify-between"><span>0 - 100 หน่วย</span> <span>3.- /หน่วย</span></li>
                            <li class="flex justify-between"><span>101 - 200 หน่วย</span> <span>4.- /หน่วย</span></li>
                            <li class="flex justify-between font-bold text-orange-900 border-t border-orange-200 mt-2 pt-1"><span>มากกว่า 200 หน่วย</span> <span>5.- /หน่วย</span></li>
                        </ul>
                    </section>

                    <section class="bg-white/40 p-5 rounded-2xl backdrop-blur-sm border border-white/50">
                        <h4 class="font-bold text-lg mb-3 text-orange-800">ร้านค้า/ธุรกิจ</h4>
                        <ul class="space-y-1.5 text-md opacity-90 ml-2 font-medium">
                            <li class="flex justify-between"><span>0 - 100 หน่วย</span> <span>4.- /หน่วย</span></li>
                            <li class="flex justify-between"><span>101 - 200 หน่วย</span> <span>5.- /หน่วย</span></li>
                            <li class="flex justify-between font-bold text-orange-900 border-t border-orange-200 mt-2 pt-1"><span>มากกว่า 200 หน่วย</span> <span>6.- /หน่วย</span></li>
                        </ul>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-slate-50 text-slate-400 py-6 text-center text-sm border-t border-slate-100">
        © 2024 ข้อสอบกลางภาค • จอมขวัญ แป้นตระกูล
    </footer>

    <script>
        function calculateElectric() {
            const unitsInput = document.getElementById('units');
            const units = parseFloat(unitsInput.value);
            const userType = document.getElementById('userType').value;
            const resultDiv = document.getElementById('result');
            
            if (isNaN(units) || units < 0) {
                alert("กรุณากรอกจำนวนหน่วยไฟฟ้าให้ถูกต้องนะจ๊ะ");
                return;
            }

            let total = 0;
            let typeLabel = (userType === 'home') ? "บ้านอยู่อาศัย" : "ร้านค้า/ธุรกิจ";

            if (userType === 'home') {
                if (units <= 100) {
                    total = units * 3;
                } else if (units <= 200) {
                    total = (100 * 3) + ((units - 100) * 4);
                } else {
                    total = (100 * 3) + (100 * 4) + ((units - 200) * 5);
                }
            } else {
                if (units <= 100) {
                    total = units * 4;
                } else if (units <= 200) {
                    total = (100 * 4) + ((units - 100) * 5);
                } else {
                    total = (100 * 4) + (100 * 5) + ((units - 200) * 6);
                }
            }

            resultDiv.classList.remove('hidden');
            document.getElementById('resUserType').innerText = typeLabel;
            document.getElementById('resUnits').innerText = units.toLocaleString();
            document.getElementById('totalPrice').innerText = total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        function clearForm() {
            document.getElementById('units').value = '';
            document.getElementById('userType').selectedIndex = 0;
            document.getElementById('result').classList.add('hidden');
        }
    </script>
</body>
</html>