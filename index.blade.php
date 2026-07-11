<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chiffon & Co. - Product Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body style="background-color: #fff1f2;">

    <div class="bg-white shadow-sm border-b border-gray-100 py-4 mb-6">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Chiffon & Co. - Product Management
            </h2>
            <a href="/pos" class="text-sm font-bold text-emerald-700 hover:underline">➡️ Buka Halaman Kasir (POS)</a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pb-12">
        <div class="bg-white p-6 rounded-lg shadow-md border-t-8" style="border-top-color: #a7c957;">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-800">Daftar Produk Chiffon & Co.</h3>
                <button class="bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-bold hover:opacity-90">+ Add Product</button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-sm uppercase font-semibold border-b border-gray-100">
                            <th class="p-4">ID</th>
                            <th class="p-4">Photo</th>
                            <th class="p-4">Product Name</th>
                            <th class="p-4">Category</th>
                            <th class="p-4">Price</th>
                            <th class="p-4">Stock</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 text-sm divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-4">1</td>
                            <td class="p-4"><img src="{{ asset('assets/img/prod_sourdough.jfif') }}" class="w-12 h-12 object-cover rounded-lg border border-gray-100"></td>
                            <td class="p-4 font-bold text-gray-900">Signature Sourdough</td>
                            <td class="p-4 text-gray-500">Artisan Sourdough</td>
                            <td class="p-4 font-semibold text-emerald-700">Rp 45.000</td>
                            <td class="p-4 text-gray-500">10 pcs</td>
                        </tr>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-4">2</td>
                            <td class="p-4"><img src="{{ asset('assets/img/prod_croissant.jfif') }}" class="w-12 h-12 object-cover rounded-lg border border-gray-100"></td>
                            <td class="p-4 font-bold text-gray-900">Butter Croissant</td>
                            <td class="p-4 text-gray-500">Premium Pastries</td>
                            <td class="p-4 font-semibold text-emerald-700">Rp 22.000</td>
                            <td class="p-4 text-gray-500">25 pcs</td>
                        </tr>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-4">3</td>
                            <td class="p-4"><img src="{{ asset('assets/img/prod_cookies.jfif') }}" class="w-12 h-12 object-cover rounded-lg border border-gray-100"></td>
                            <td class="p-4 font-bold text-gray-900">Choco Chip Softie</td>
                            <td class="p-4 text-gray-500">Gourmet Cookies</td>
                            <td class="p-4 font-semibold text-emerald-700">Rp 15.000</td>
                            <td class="p-4 text-gray-500">40 pcs</td>
                        </tr>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-4">4</td>
                            <td class="p-4"><img src="{{ asset('assets/img/prod_cheesecake.jfif') }}" class="w-12 h-12 object-cover rounded-lg border border-gray-100"></td>
                            <td class="p-4 font-bold text-gray-900">NY Cheesecake Slice</td>
                            <td class="p-4 text-gray-500">Cakes & Desserts</td>
                            <td class="p-4 font-semibold text-emerald-700">Rp 35.000</td>
                            <td class="p-4 text-gray-500">12 pcs</td>
                        </tr>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-4">5</td>
                            <td class="p-4"><img src="{{ asset('assets/img/prod_bagel.jfif') }}" class="w-12 h-12 object-cover rounded-lg border border-gray-100"></td>
                            <td class="p-4 font-bold text-gray-900">Sesame Bagel</td>
                            <td class="p-4 text-gray-500">Artisan Sourdough</td>
                            <td class="p-4 font-semibold text-emerald-700">Rp 18.000</td>
                            <td class="p-4 text-gray-500">20 pcs</td>
                        </tr>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-4">6</td>
                            <td class="p-4"><img src="{{ asset('assets/img/prod_danish.jfif') }}" class="w-12 h-12 object-cover rounded-lg border border-gray-100"></td>
                            <td class="p-4 font-bold text-gray-900">Peach Danish</td>
                            <td class="p-4 text-gray-500">Premium Pastries</td>
                            <td class="p-4 font-semibold text-emerald-700">Rp 24.000</td>
                            <td class="p-4 text-gray-500">18 pcs</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>