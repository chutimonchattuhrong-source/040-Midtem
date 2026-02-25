<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.2 คำนวณผลคูณของตัวเลข</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #fff9f5; /* พื้นหลังสีครีมอ่อน */
        }
        .pastel-gradient {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#ffb085] text-white p-4 flex justify-between items-center px-10 shadow-md">
        <div class="flex items-center gap-2">
            <div class="bg-white/30 p-1.5 rounded-lg backdrop-blur-sm">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center">
            <a href="#" class="hover:text-orange-100 transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer hover:text-orange-100 transition">การเขียนโปรแกรมแบบมีเงื่อนไข <span>▼</span></div>
            <div class="flex items-center gap-1 cursor-pointer hover:text-orange-100 transition">เขียนโปรแกรมวนซ้ำ <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white rounded-[2rem] shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[420px] border border-orange-50">
            
            <div class="p-10 flex-1 flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-[#ff8d6d]">2.2 คำนวณผลคูณของตัวเลข</h2>
                <div class="mb-6">
                    <label class="block text-gray-500 mb-2 font-medium">กรอกจำนวนเต็มบวก (n)</label>
                    <input type="number" id="nValue" placeholder="ระบุตัวเลข เช่น 5" 
                        class="w-full p-4 border-2 border-[#fff0e6] rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#ffb085] bg-[#fffaf7] transition-all text-gray-600">
                </div>
                <div class="flex gap-4">
                    <button onclick="calculateProduct()" class="flex-1 bg-[#ffccac] hover:bg-[#ffb085] text-[#8a4d3b] py-3.5 rounded-2xl font-bold transition duration-300 shadow-lg shadow-orange-100">
                        คำนวณ
                    </button>
                    <button onclick="resetForm()" class="flex-1 bg-[#f1f2f6] hover:bg-[#dfe4ea] text-[#747d8c] py-3.5 rounded-2xl font-bold transition duration-300">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultBox" class="mt-8 p-5 bg-[#fff4ed] rounded-2xl hidden border border-[#ffeadb] animate-fade-in">
                    <p class="text-[#d35400] text-xl font-extrabold" id="productResult"></p>
                    <p class="text-orange-400 text-sm mt-2 italic break-all" id="productProcess"></p>
                </div>
            </div>

            <div class="bg-[#ff9a8b] p-10 flex-1 text-white flex flex-col justify-center relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white opacity-10 rounded-full"></div>
                <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-white opacity-10 rounded-full"></div>

                <div class="relative z-10">
                    <h2 class="text-2xl font-bold mb-6 text-center">รายละเอียดโจทย์ 💡</h2>
                    <p class="mb-6 text-center leading-relaxed opacity-90">
                        กรอกค่า **n** เพื่อหาผลคูณสะสม<br>
                        <span class="text-3xl font-black">1 × 2 × ... × n</span>
                    </p>
                    <div class="bg-white/20 p-6 rounded-2xl backdrop-blur-sm border border-white/30 shadow-inner">
                        <p class="font-bold mb-3 underline decoration-white/50">เงื่อนไขการคำนวณ</p>
                        <ul class="space-y-3 text-sm list-none">
                            <li class="flex items-center gap-2">
                                <span class="bg-white text-[#ff9a8b] rounded-full w-4 h-4 flex items-center justify-center text-[10px]">✔</span>
                                คำนวณในช่วง 1 ถึง n
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="bg-white text-[#ff9a8b] rounded-full w-4 h-4 flex items-center justify-center text-[10px]">✔</span>
                                รับเฉพาะจำนวนเต็มบวก
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="bg-white text-[#ff9a8b] rounded-full w-4 h-4 flex items-center justify-center text-[10px]">✔</span>
                                แสดงผลลัพธ์พร้อมวิธีคิด
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white text-[#ffb085] text-center py-5 text-sm font-medium border-t border-orange-50">
        © 2024 ข้อสอบกลางภาค ✨ สงวนลิขสิทธิ์ จอมขวัญ แป้นตระกูล
    </footer>

    <script>
        function calculateProduct() {
            const n = parseInt(document.getElementById('nValue').value);
            const resultBox = document.getElementById('resultBox');
            const productResult = document.getElementById('productResult');
            const productProcess = document.getElementById('productProcess');

            if (isNaN(n) || n < 1) {
                alert("กรุณากรอกจำนวนเต็มบวกที่มากกว่า 0 นะคะ 😊");
                return;
            }

            let total = 1;
            let processArr = [];

            for (let i = 1; i <= n; i++) {
                total *= i;
                processArr.push(i);
            }

            resultBox.classList.remove('hidden');
            productResult.innerText = `ผลคูณทั้งหมดคือ : ${total.toLocaleString()}`;
            productProcess.innerText = `(วิธีคิด: ${processArr.join(' × ')})`;
        }

        function resetForm() {
            document.getElementById('nValue').value = "";
            document.getElementById('resultBox').classList.add('hidden');
        }
    </script>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.4s ease-out forwards;
        }
    </style>
</body>
</html>