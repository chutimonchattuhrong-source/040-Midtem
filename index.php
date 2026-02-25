<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำอธิบายการสอบกลางภาค</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
        .bg-gradient-pastel {
            /* เปลี่ยนเป็นสีไล่ระดับพาสเทล ชมพู-ฟ้า-ม่วงอ่อน */
            background: linear-gradient(135deg, #fbcfe8 0%, #e0e7ff 50%, #ddd6fe 100%);
        }
        .dropdown:hover .dropdown-menu {
            display: block;
        }
    </style>
</head>
<body class="bg-gradient-pastel min-h-screen">

    <nav class="bg-white/80 backdrop-blur-md text-gray-700 p-4 sticky top-0 z-50 shadow-sm">
        <div class="container mx-auto flex justify-between items-center px-6">
            <div class="flex items-center gap-3">
                <div class="bg-pink-300 p-1.5 rounded-lg shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                </div>
                <span class="text-xl font-bold tracking-wide text-gray-800">สอบกลางภาค</span>
            </div>
            
            <div class="hidden md:flex gap-8 text-sm font-medium items-center">
                <a href="#" class="text-pink-500 border-b-2 border-pink-400 pb-1">คำอธิบาย</a>
                
                <div class="relative dropdown group">
                    <a href="#" class="hover:text-pink-400 transition flex items-center gap-1 py-2">
                        การเขียนโปรแกรมแบบมีเงื่อนไข 
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                    <div class="dropdown-menu absolute hidden bg-white text-gray-700 rounded-xl shadow-xl w-56 mt-0 py-2 border border-pink-100">
                        <a href="w01.php" class="block px-4 py-2 hover:bg-pink-50 transition border-b border-gray-50">ข้อที่ 1.1 (20 คะแนน)</a>
                        <a href="w02.php" class="block px-4 py-2 hover:bg-pink-50 transition border-b border-gray-50">ข้อที่ 1.2 (20 คะแนน)</a>
                        <a href="w03.php" class="block px-4 py-2 hover:bg-pink-50 transition border-b border-gray-50 text-gray-400">ข้อที่ 1.3 (10 คะแนน)</a>
                        <a href="w04.php" class="block px-4 py-2 hover:bg-pink-50 transition border-b border-gray-50 text-gray-400">ข้อที่ 1.4 (10 คะแนน)</a>
                        <a href="w05.php" class="block px-4 py-2 hover:bg-pink-50 transition border-b border-gray-50 text-gray-400">ข้อที่ 1.5 (10 คะแนน)</a>
                        <a href="w06.php" class="block px-4 py-2 hover:bg-pink-50 transition text-gray-400">ข้อที่ 1.6 (10 คะแนน)</a>
                    </div>
                </div>

                <div class="relative dropdown group">
                    <a href="#" class="hover:text-blue-400 transition flex items-center gap-1 py-2">
                        เขียนโปรแกรมวนซ้ำ
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                    <div class="dropdown-menu absolute hidden bg-white text-gray-700 rounded-xl shadow-xl w-56 mt-0 py-2 border border-blue-100">
                         <a href="w07.php" class="block px-4 py-2 hover:bg-blue-50 transition border-b border-gray-50">ข้อที่ 2.1 (10 คะแนน)</a>
                         <a href="w08.php" class="block px-4 py-2 hover:bg-blue-50 transition border-b border-gray-50">ข้อที่ 2.2 (10 คะแนน)</a>
                         <a href="w09.php" class="block px-4 py-2 hover:bg-blue-50 transition border-b border-gray-50">ข้อที่ 2.3 (10 คะแนน)</a>
                         <a href="w10.php" class="block px-4 py-2 hover:bg-blue-50 transition border-b border-gray-50">ข้อที่ 2.4 (10 คะแนน)</a>
                         <a href="w11.php" class="block px-4 py-2 hover:bg-blue-50 transition border-b border-gray-50">ข้อที่ 2.5 (10 คะแนน)</a>
                         <a href="w12.php" class="block px-4 py-2 hover:bg-blue-50 transition border-b border-gray-50">ข้อที่ 2.6 (20 คะแนน)</a>
                         <a href="w13.php" class="block px-4 py-2 hover:bg-blue-50 transition">ข้อที่ 2.7 (30 คะแนน)</a>  
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto py-12 px-4">
        <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-xl overflow-hidden max-w-5xl mx-auto border border-white">
            
            <div class="p-8 text-center border-b border-gray-100">
                <h1 class="text-3xl font-bold text-gray-700 mb-8">คำอธิบายการสอบกลางภาค</h1>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left bg-white/50 p-6 rounded-2xl border border-pink-100">
                    <div class="space-y-2">
                        <p><span class="font-semibold text-pink-400">สอบกลางภาค:</span> ภาคเรียนที่ 2/2567</p>
                        <p><span class="font-semibold text-pink-400">รหัสวิชา:</span> 31910-2011</p>
                        <p><span class="font-semibold text-pink-400">แผนกสาขาวิชา:</span> เทคโนโลยีธุรกิจดิจิทัล</p>
                    </div>
                    <div class="space-y-2">
                        <p><span class="font-semibold text-pink-400">วิชา:</span> การพัฒนาเว็บไซต์ทางธุรกิจ</p>
                        <p><span class="font-semibold text-pink-400">นักเรียน:</span> จอมขวัญ แป้นตระกูล</p>
                        <p><span class="font-semibold text-pink-400">วิทยาลัย:</span> วิทยาลัยเทคนิคสระบุรี</p>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-pink-50/50 text-center">
                <p class="text-gray-600">
                    กรุณาเลือกทำข้อสอบตามหัวข้อด้านล่างตามลำดับ หรือเลือกทำเฉพาะข้อที่สนใจ
                </p>
                <p class="text-sm mt-1">
                    โดยต้องเลือกทำ <span class="text-pink-400 font-bold">"การเขียนโปรแกรมแบบมีเงื่อนไข" ให้ได้ 20 คะแนน</span> 
                    และ <span class="text-blue-400 font-bold">"การเขียนโปรแกรมแบบวนซ้ำ" 20 คะแนน</span>
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-100">
                
                <div class="p-8 hover:bg-pink-50/30 transition">
                    <h3 class="text-lg font-bold text-gray-700 mb-6 flex items-center gap-2">
                        <span class="bg-pink-200 text-pink-500 w-8 h-8 flex items-center justify-center rounded-full">1</span>
                        ข้อที่ 1.1 - 1.6 การเขียนโปรแกรมแบบมีเงื่อนไข
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex justify-between items-center group">
                            <a href="w01.php" class="text-gray-500 group-hover:text-pink-500 transition">1. คำนวณเงินเดือนพนักงาน</a>
                            <span class="text-xs bg-pink-100 text-pink-400 px-2 py-1 rounded-full font-bold">(20 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w02.php" class="text-gray-500 group-hover:text-pink-500 transition">2. คำนวณภาษีรถยนต์</a>
                            <span class="text-xs bg-pink-100 text-pink-400 px-2 py-1 rounded-full font-bold">(20 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w03.php" class="text-gray-500 group-hover:text-pink-500 transition">3. คำนวณค่าไฟฟ้า</a>
                            <span class="text-xs bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full">(10 คะแนน)</span>
                        </li>
                        </ul>
                </div>

                <div class="p-8 hover:bg-blue-50/30 transition">
                    <h3 class="text-lg font-bold text-gray-700 mb-6 flex items-center gap-2">
                        <span class="bg-blue-200 text-blue-500 w-8 h-8 flex items-center justify-center rounded-full">2</span>
                        ข้อที่ 2.1 - 2.7 การเขียนโปรแกรมแบบวนซ้ำ
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex justify-between items-center group">
                            <a href="w07.php" class="text-gray-500 group-hover:text-blue-500 transition">1. คำนวณผลรวมเลขคู่</a>
                            <span class="text-xs bg-blue-50 text-blue-400 px-2 py-1 rounded-full">(10 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w13.php" class="text-gray-500 group-hover:text-blue-500 transition font-medium">7. ค้นหาจำนวนเฉพาะ</a>
                            <span class="text-xs bg-blue-400 text-white px-2 py-1 rounded-full font-bold">(30 คะแนน)</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        <footer class="mt-8 text-center text-gray-500 text-sm">
            © 2024 ข้อสอบกลางภาค • จอมขวัญ แป้นตระกูล
        </footer>
    </div>
</body>
</html>