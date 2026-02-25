<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.2 คำนวณภาษีรถยนต์</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f8fafc; }
        .gradient-bg { background: linear-gradient(135deg, #ff6b6b 0%, #f06595 100%); }
    </style>
</head>
<body class="min-h-screen">

    <nav class="bg-[#2e289b] text-white py-4 px-8 flex justify-between items-center shadow-lg sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="bg-blue-600 p-1.5 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
            </div>
            <span class="text-xl font-bold tracking-wide">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-8 text-sm">
            <a href="#" class="hover:text-blue-400 transition">คำอธิบาย</a>
            <a href="#" class="text-blue-400 font-medium">การเขียนโปรแกรมแบบมีเงื่อนไข ▾</a>
            <a href="#" class="hover:text-blue-400 transition">เขียนโปรแกรมวนซ้ำ ▾</a>
        </div>
    </nav>

    <main class="container mx-auto mt-12 mb-12 px-4">
        <div class="max-w-5xl mx-auto bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row border border-gray-100">
            
            <div class="flex-1 p-10 lg:p-14">
                <h2 class="text-3xl font-bold text-gray-800 mb-8 border-l-4 border-pink-500 pl-4">1.2 คำนวณภาษีรถยนต์</h2>
                
                <div class="space-y-6">
                    <div class="group">
                        <label class="block text-gray-600 mb-2 font-medium group-focus-within:text-pink-600 transition">ขนาด CC ของรถยนต์</label>
                        <input type="number" id="cc" placeholder="เช่น 1500" class="w-full border-2 border-gray-100 rounded-xl p-4 outline-none focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 transition-all bg-gray-50">
                    </div>

                    <div class="group">
                        <label class="block text-gray-600 mb-2 font-medium group-focus-within:text-pink-600 transition">ประเภทของรถยนต์</label>
                        <select id="carType" class="w-full border-2 border-gray-100 rounded-xl p-4 outline-none focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 transition-all bg-gray-50 appearance-none cursor-pointer">
                            <option value="personal">รถยนต์ส่วนบุคคล</option>
                            <option value="truck">รถกระบะ</option>
                        </select>
                    </div>

                    <div class="group">
                        <label class="block text-gray-600 mb-2 font-medium group-focus-within:text-pink-600 transition">อายุของรถยนต์ (ปี)</label>
                        <input type="number" id="age" placeholder="เช่น 6" class="w-full border-2 border-gray-100 rounded-xl p-4 outline-none focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 transition-all bg-gray-50">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <button onclick="calculateTax()" class="flex-1 bg-[#e91e63] hover:bg-[#d81b60] text-white font-bold py-4 rounded-xl shadow-lg shadow-pink-200 transition-all active:scale-95">
                            คำนวณภาษี
                        </button>
                        <button onclick="clearForm()" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-4 rounded-xl transition-all active:scale-95">
                            เคลียร์ผลลัพธ์
                        </button>
                    </div>

                    <div id="result" class="mt-8 p-6 bg-pink-50 rounded-2xl border-2 border-dashed border-pink-200 hidden animate-fade-in">
                        <p class="text-sm text-pink-600 mb-1">ผลการคำนวณภาษีสุทธิ</p>
                        <p id="taxValue" class="text-4xl font-bold text-gray-800 tracking-tight"></p>
                        <p id="discountLabel" class="text-xs text-green-600 mt-2 font-medium"></p>
                    </div>
                </div>
            </div>

            <div class="flex-1 gradient-bg p-10 lg:p-14 text-white flex flex-col justify-center relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-2xl font-bold mb-8 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        โปรแกรมคำนวณภาษีรถยนต์
                    </h3>
                    
                    <div class="space-y-8 text-sm opacity-95">
                        <section>
                            <h4 class="font-bold text-lg mb-3 border-b border-white/30 pb-1">**รถยนต์ส่วนบุคคล**</h4>
                            <ul class="space-y-1 ml-4 list-disc">
                                <li>CC ไม่เกิน 1,500: 500 บาท</li>
                                <li>CC 1,501 - 2,000: 1,000 บาท</li>
                                <li>CC มากกว่า 2,000: 1,500 บาท</li>
                            </ul>
                        </section>

                        <section>
                            <h4 class="font-bold text-lg mb-3 border-b border-white/30 pb-1">**รถกระบะ**</h4>
                            <ul class="space-y-1 ml-4 list-disc">
                                <li>CC ไม่เกิน 1,500: 400 บาท</li>
                                <li>CC 1,501 - 2,000: 800 บาท</li>
                                <li>CC มากกว่า 2,000: 1,200 บาท</li>
                            </ul>
                        </section>

                        <section class="bg-white/10 p-4 rounded-2xl backdrop-blur-sm border border-white/20">
                            <h4 class="font-bold text-lg mb-2">**ส่วนลดตามอายุรถยนต์**</h4>
                            <ul class="space-y-1 ml-4">
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 bg-yellow-300 rounded-full"></span>
                                    มากกว่า 5 ปี: ลด 10%
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 bg-yellow-300 rounded-full"></span>
                                    มากกว่า 10 ปี: ลด 20%
                                </li>
                            </ul>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function calculateTax() {
            const cc = parseFloat(document.getElementById('cc').value);
            const carType = document.getElementById('carType').value;
            const age = parseFloat(document.getElementById('age').value);
            const resultDiv = document.getElementById('result');
            const taxValue = document.getElementById('taxValue');
            const discountLabel = document.getElementById('discountLabel');

            if (isNaN(cc) || isNaN(age)) {
                alert("กรุณากรอกข้อมูลให้ครบถ้วน");
                return;
            }

            let baseTax = 0;

            // คำนวณตามประเภทรถ
            if (carType === 'personal') {
                if (cc <= 1500) baseTax = 500;
                else if (cc <= 2000) baseTax = 1000;
                else baseTax = 1500;
            } else {
                if (cc <= 1500) baseTax = 400;
                else if (cc <= 2000) baseTax = 800;
                else baseTax = 1200;
            }

            // คำนวณส่วนลดตามอายุ
            let discountRate = 0;
            if (age > 10) discountRate = 0.20;
            else if (age > 5) discountRate = 0.10;

            const finalTax = baseTax * (1 - discountRate);

            // แสดงผลลัพธ์
            resultDiv.classList.remove('hidden');
            taxValue.innerText = finalTax.toLocaleString() + ' บาท';
            discountLabel.innerText = discountRate > 0 
                ? `(ได้รับส่วนลดอายุรถ ${discountRate * 100}% จากราคาปกติ ${baseTax} บาท)` 
                : 'ไม่มีส่วนลดอายุรถ';
        }

        function clearForm() {
            document.getElementById('cc').value = '';
            document.getElementById('age').value = '';
            document.getElementById('carType').selectedIndex = 0;
            document.getElementById('result').classList.add('hidden');
        }
    </script>

    <footer class="text-center py-10 text-gray-400 text-sm">
        © 2024 ข้อสอบกลางภาค สงวนลิขสิทธิ์ จอมขวัญ แป้นตระกูล
    </footer>
</body>
</html>