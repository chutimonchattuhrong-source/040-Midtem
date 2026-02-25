<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.5 คำนวณค่าบริการอินเทอร์เน็ต</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #f8fafc; /* สีพื้นหลังพาสเทลสว่าง */
        }
        .pastel-gradient {
            background: linear-gradient(135deg, #fbcfe8 0%, #e0e7ff 50%, #ddd6fe 100%);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-white/80 backdrop-blur-md text-gray-600 py-4 px-10 flex justify-between items-center shadow-sm sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="bg-pink-300 p-1 rounded-lg shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wide text-gray-700">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-8 text-sm font-medium">
            <a href="#" class="hover:text-pink-500 transition">คำอธิบาย</a>
            <a href="#" class="text-pink-500">การเขียนโปรแกรมแบบมีเงื่อนไข ▾</a>
            <a href="#" class="hover:text-pink-500 transition">เขียนโปรแกรมวนซ้ำ ▾</a>
        </div>
    </nav>

    <div class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-3xl shadow-2xl shadow-purple-100 overflow-hidden max-w-5xl w-full flex flex-col md:flex-row border border-white">
            
            <div class="flex-1 p-10 lg:p-14">
                <h2 class="text-2xl font-bold text-gray-700 mb-8 flex items-center gap-2">
                    <span class="w-2 h-8 bg-pink-300 rounded-full"></span>
                    1.5 คำนวณค่าบริการอินเทอร์เน็ต
                </h2>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-gray-500 mb-2 text-sm font-medium">จำนวนชั่วโมงใช้งาน</label>
                        <input type="number" id="hours" placeholder="กรอกจำนวนชั่วโมง" class="w-full border border-purple-100 bg-purple-50/30 rounded-xl p-3 outline-none focus:ring-2 focus:ring-pink-200 transition-all placeholder:text-gray-300">
                    </div>

                    <div>
                        <label class="block text-gray-500 mb-2 text-sm font-medium">แพ็กเกจอินเทอร์เน็ต</label>
                        <select id="package" class="w-full border border-purple-100 bg-purple-50/30 rounded-xl p-3 outline-none focus:ring-2 focus:ring-pink-200 bg-white cursor-pointer text-gray-600">
                            <option value="basic">Basic Package</option>
                            <option value="premium">Premium Package</option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button onclick="calculateInternet()" class="flex-1 bg-purple-400 hover:bg-purple-500 text-white font-bold py-3 rounded-xl transition-all shadow-lg shadow-purple-100 active:scale-95">
                            คำนวณ
                        </button>
                        <button onclick="clearForm()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-500 font-bold py-3 rounded-xl transition-all active:scale-95">
                            ล้างข้อมูล
                        </button>
                    </div>

                    <div id="result" class="mt-6 p-6 bg-emerald-50 rounded-2xl border border-emerald-100 hidden transition-all">
                        <p class="text-xs text-emerald-600 font-bold uppercase tracking-wider mb-1">สรุปค่าบริการทั้งหมด</p>
                        <p id="totalCharge" class="text-4xl font-black text-emerald-700"></p>
                    </div>
                </div>
            </div>

            <div class="flex-1 pastel-gradient p-10 lg:p-14 text-gray-700">
                <h3 class="text-2xl font-bold mb-6 text-center text-indigo-900/70">รายละเอียดแพ็กเกจ</h3>
                <p class="text-sm mb-8 text-center text-indigo-800/60 leading-relaxed">เลือกแพ็กเกจที่คุณต้องการและตรวจสอบอัตราค่าบริการตามช่วงเวลาการใช้งานจริง</p>
                
                <div class="space-y-6">
                    <section class="bg-white/40 p-5 rounded-2xl backdrop-blur-sm border border-white/50">
                        <h4 class="font-bold text-indigo-900/70 mb-3 flex items-center gap-2">
                            <span class="w-2 h-2 bg-pink-400 rounded-full"></span>
                            แพ็กเกจ Basic
                        </h4>
                        <ul class="space-y-2 text-xs text-indigo-800/80">
                            <li class="flex justify-between"><span>0-20 ชั่วโมง:</span> <b>10 บาท/ชม.</b></li>
                            <li class="flex justify-between"><span>21-50 ชั่วโมง:</span> <b>8 บาท/ชม.</b></li>
                            <li class="flex justify-between"><span>มากกว่า 50 ชั่วโมง:</span> <b>5 บาท/ชม.</b></li>
                            <li class="pt-2 border-t border-indigo-200/50 flex justify-between font-bold">
                                <span>ค่าบริการคงที่:</span> <span>100 บาท</span>
                            </li>
                        </ul>
                    </section>

                    <section class="bg-white/40 p-5 rounded-2xl backdrop-blur-sm border border-white/50">
                        <h4 class="font-bold text-indigo-900/70 mb-3 flex items-center gap-2">
                            <span class="w-2 h-2 bg-purple-400 rounded-full"></span>
                            แพ็กเกจ Premium
                        </h4>
                        <ul class="space-y-2 text-xs text-indigo-800/80">
                            <li class="flex justify-between"><span>0-20 ชั่วโมง:</span> <b>15 บาท/ชม.</b></li>
                            <li class="flex justify-between"><span>21-50 ชั่วโมง:</span> <b>12 บาท/ชม.</b></li>
                            <li class="flex justify-between"><span>มากกว่า 50 ชั่วโมง:</span> <b>10 บาท/ชม.</b></li>
                            <li class="pt-2 border-t border-indigo-200/50 flex justify-between font-bold">
                                <span>ค่าบริการคงที่:</span> <span>200 บาท</span>
                            </li>
                        </ul>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white py-6 text-center text-xs text-gray-400 border-t border-gray-100">
        © 2024 ข้อสอบกลางภาค • สงวนลิขสิทธิ์ จอมขวัญ แป้นตระกูล
    </footer>

    <script>
        function calculateInternet() {
            const hours = parseFloat(document.getElementById('hours').value);
            const pkg = document.getElementById('package').value;
            const resultDiv = document.getElementById('result');
            const totalChargeP = document.getElementById('totalCharge');

            if (isNaN(hours) || hours < 0) {
                alert("กรุณากรอกจำนวนชั่วโมงให้ถูกต้องนะคะ");
                return;
            }

            let hourlyRate = 0;
            let fixedCharge = 0;

            if (pkg === 'basic') {
                fixedCharge = 100;
                if (hours <= 20) hourlyRate = 10;
                else if (hours <= 50) hourlyRate = 8;
                else hourlyRate = 5;
            } else {
                fixedCharge = 200;
                if (hours <= 20) hourlyRate = 15;
                else if (hours <= 50) hourlyRate = 12;
                else hourlyRate = 10;
            }

            const total = (hours * hourlyRate) + fixedCharge;

            resultDiv.classList.remove('hidden');
            totalChargeP.innerText = total.toLocaleString() + " บาท";
        }

        function clearForm() {
            document.getElementById('hours').value = '';
            document.getElementById('package').selectedIndex = 0;
            document.getElementById('result').classList.add('hidden');
        }
    </script>
</body>
</html>