<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.1 คำนวณผลรวมเลขคู่</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #f0f4ff; /* พื้นหลังสีฟ้าอ่อนพาสเทล */
        }
        .pastel-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#a29bfe] text-white p-4 flex justify-between items-center px-10 shadow-md">
        <div class="flex items-center gap-2">
            <div class="bg-white/30 p-1 rounded-lg">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center">
            <a href="#" class="text-purple-100 hover:text-white transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer text-purple-100 hover:text-white">การเขียนโปรแกรมแบบมีเงื่อนไข <span>▼</span></div>
            <div class="flex items-center gap-1 cursor-pointer text-purple-100 hover:text-white">เขียนโปรแกรมวนซ้ำ <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4">
        <div class="pastel-card rounded-3xl shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[450px] border border-white">
            
            <div class="p-10 flex-1 flex flex-col justify-center bg-white/50">
                <h2 class="text-2xl font-bold mb-6 text-[#6c5ce7]">2.1 คำนวณผลรวมเลขคู่</h2>
                <div class="mb-6">
                    <label class="block text-gray-500 mb-2 font-medium">กรอกจำนวนเต็มบวก (n)</label>
                    <input type="number" id="nValue" placeholder="ตัวอย่างเช่น 10" 
                        class="w-full p-4 border-2 border-[#efecff] rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#a29bfe] bg-white/80 transition-all text-gray-600">
                </div>
                <div class="flex gap-4">
                    <button onclick="calculateSum()" class="flex-1 bg-[#81ecec] hover:bg-[#00cec9] text-[#2d3436] py-3 rounded-xl font-bold transition duration-300 shadow-lg shadow-cyan-100">
                        คำนวณ
                    </button>
                    <button onclick="clearResult()" class="flex-1 bg-[#dfe6e9] hover:bg-[#b2bec3] text-[#636e72] py-3 rounded-xl font-bold transition duration-300">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultBox" class="mt-8 p-5 bg-[#f8f7ff] rounded-2xl hidden border-2 border-[#efecff] animate-pulse-once">
                    <p class="text-[#6c5ce7] text-xl font-bold" id="sumResult"></p>
                    <p class="text-gray-400 text-sm mt-2 italic" id="sumProcess"></p>
                </div>
            </div>

            <div class="bg-[#fab1a0] p-10 flex-1 text-white flex flex-col justify-center relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full"></div>
                <div class="absolute -bottom-10 -left-10 w-24 h-24 bg-white/10 rounded-full"></div>

                <h2 class="text-2xl font-bold mb-6 text-center">รายละเอียดโจทย์ ✨</h2>
                <p class="mb-6 text-center leading-relaxed opacity-90">
                    โปรแกรมจะช่วยคุณหาผลรวมของ<br><span class="text-3xl font-bold">เลขคู่</span><br>ตั้งแต่ 1 จนถึงค่าที่คุณกำหนด
                </p>
                
                <div class="bg-white/20 p-6 rounded-2xl backdrop-blur-sm border border-white/30">
                    <p class="font-bold mb-3 flex items-center gap-2">
                        <span class="bg-white text-[#fab1a0] rounded-full w-5 h-5 flex items-center justify-center text-xs">?</span>
                        เงื่อนไขการทำงาน
                    </p>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-2">
                            <span>•</span>
                            <span>ตรวจสอบตัวเลขทีละตัว (Loop)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span>•</span>
                            <span>เลือกเฉพาะเลขที่หารด้วย 2 ลงตัว</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span>•</span>
                            <span>นำมาบวกสะสมและแสดงผลลัพธ์</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white/50 backdrop-blur-md text-gray-400 text-center py-4 text-sm border-t border-white">
        © 2024 ข้อสอบกลางภาค • สงวนลิขสิทธิ์ จอมขวัญ แป้นตระกูล
    </footer>

    <script>
        function calculateSum() {
            const n = parseInt(document.getElementById('nValue').value);
            const resultBox = document.getElementById('resultBox');
            const sumResult = document.getElementById('sumResult');
            const sumProcess = document.getElementById('sumProcess');

            if (isNaN(n) || n < 1) {
                alert("กรุณากรอกจำนวนเต็มบวกที่มากกว่า 0 นะคะ 😊");
                return;
            }

            let sum = 0;
            let evens = [];

            for (let i = 1; i <= n; i++) {
                if (i % 2 === 0) {
                    sum += i;
                    evens.push(i);
                }
            }

            resultBox.classList.remove('hidden');
            sumResult.innerText = `✨ ผลรวมคือ : ${sum.toLocaleString()}`;
            sumProcess.innerText = evens.length > 0 
                ? `คิดจาก: ${evens.join(' + ')}` 
                : "ไม่มีเลขคู่ในช่วงนี้";
        }

        function clearResult() {
            document.getElementById('nValue').value = "";
            document.getElementById('resultBox').classList.add('hidden');
        }
    </script>
</body>
</html>