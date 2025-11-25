<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Smart SMANSABAYA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800" x-data="kantinApp()">

    <div class="max-w-md mx-auto bg-white h-screen relative shadow-2xl overflow-hidden flex flex-col">
        
        <div class="bg-green-600 p-5 rounded-b-3xl shadow-md sticky top-0 z-20 flex-none">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <p class="text-green-100 text-xs font-medium">Selamat Datang,</p>
                    <h1 class="text-white text-xl font-bold">Siswa SMANSABAYA</h1>
                </div>
                <div class="bg-white/20 p-2 rounded-full backdrop-blur-sm relative cursor-pointer hover:bg-white/30 transition" @click="toggleCart()">
                    <i class="fas fa-shopping-basket text-white"></i>
                    <span x-show="cart.length > 0" x-cloak class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center animate-bounce" x-text="cart.length"></span>
                </div>
            </div>

            <div class="relative">
                <input type="text" x-model="search" placeholder="Cari jajanan favoritmu..." class="w-full py-3 pl-10 pr-4 bg-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-300 shadow-sm placeholder-gray-400">
                <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto hide-scrollbar pb-24 pt-4 px-5">
            
            <div class="mb-6">
                <h3 class="font-bold text-gray-800 mb-3 text-sm">Kategori Menu</h3>
                <div class="flex gap-3 overflow-x-auto hide-scrollbar pb-2">
                    <template x-for="cat in categories" :key="cat">
                        <button 
                            @click="activeCategory = cat"
                            :class="activeCategory === cat ? 'bg-green-600 text-white shadow-lg shadow-green-200' : 'bg-white text-gray-500 border border-gray-100 hover:bg-gray-50'"
                            class="px-5 py-2 rounded-full text-xs font-medium whitespace-nowrap shadow-sm transition-all duration-200"
                            x-text="cat">
                        </button>
                    </template>
                </div>
            </div>

            <div class="mb-6 relative rounded-2xl overflow-hidden h-40 bg-gradient-to-r from-green-500 to-teal-400 shadow-lg flex items-center px-5 group cursor-pointer">
                <div class="w-2/3 text-white z-10 relative">
                    <span class="bg-yellow-400 text-green-900 text-[10px] font-bold px-2 py-1 rounded mb-2 inline-block shadow-sm">PROMO KANTIN</span>
                    <h2 class="text-lg font-bold leading-tight">Paket Hemat<br>Istirahat</h2>
                    <p class="text-xs opacity-90 mt-1">Diskon spesial hari ini!</p>
                </div>
                <div class="absolute -right-6 -bottom-6 opacity-20 transform group-hover:scale-110 transition duration-500 rotate-12">
                     <i class="fas fa-hamburger text-9xl text-white"></i>
                </div>
            </div>

            <div>
                <div class="flex justify-between items-end mb-3">
                    <h3 class="font-bold text-gray-800 text-sm">Daftar Menu</h3>
                    <span class="text-[10px] text-gray-400" x-text="filteredProducts.length + ' item'"></span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <template x-for="item in filteredProducts" :key="item.id">
                        <div class="bg-white p-3 rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.05)] hover:shadow-[0_8px_25px_-5px_rgba(0,0,0,0.1)] transition-all duration-300 border border-gray-50 flex flex-col h-full group relative overflow-hidden">
                            
                            <div x-show="item.stock === 0" class="absolute inset-0 bg-white/60 z-20 flex items-center justify-center backdrop-blur-[1px]">
                                <span class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full transform -rotate-12 shadow-lg">HABIS</span>
                            </div>

                            <div class="relative h-28 w-full mb-3 rounded-xl overflow-hidden bg-gray-100">
                                <img :src="item.image" alt="Food" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" :class="item.stock === 0 ? 'grayscale' : ''">
                                
                                <div class="absolute top-2 left-2 bg-white/90 px-2 py-0.5 rounded-md text-[9px] font-bold text-green-700 shadow-sm" x-text="item.category"></div>
                                
                                <button 
                                    @click="addToCart(item)" 
                                    :disabled="item.stock === 0 || getCartQty(item.id) >= item.stock"
                                    :class="(item.stock === 0 || getCartQty(item.id) >= item.stock) ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-white/90 hover:bg-green-600 hover:text-white text-green-600'"
                                    class="absolute bottom-2 right-2 w-8 h-8 rounded-full flex items-center justify-center shadow-md active:scale-90 transition-all z-10">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>

                            <div class="flex-1 flex flex-col">
                                <h4 class="font-bold text-gray-800 text-xs mb-1 line-clamp-2 leading-tight" x-text="item.name"></h4>
                                
                                <div class="mb-2">
                                    <span class="text-[10px] px-1.5 py-0.5 rounded text-gray-500 bg-gray-100 border border-gray-200">
                                        Stok: <span x-text="item.stock - getCartQty(item.id)"></span>
                                    </span>
                                </div>

                                <div class="mt-auto flex justify-between items-center">
                                    <span class="text-green-600 font-bold text-sm" x-text="formatRupiah(item.price)"></span>
                                    <div class="flex items-center text-[10px] text-yellow-400 bg-yellow-50 px-1.5 py-0.5 rounded-md">
                                        <i class="fas fa-star mr-1"></i>
                                        <span class="text-gray-600 font-semibold" x-text="item.rating"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                
                <div x-show="filteredProducts.length === 0" x-cloak class="text-center py-10 text-gray-400">
                    <div class="bg-gray-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-search text-3xl text-gray-300"></i>
                    </div>
                    <p class="text-sm font-medium">Yah, menu tidak ditemukan...</p>
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 w-full max-w-md bg-white border-t border-gray-100 py-2 px-6 flex justify-between items-center z-30 pb-4 pt-3">
            <a href="#" class="flex flex-col items-center text-green-600 w-12 group">
                <div class="mb-1"><i class="fas fa-home text-xl"></i></div>
                <span class="text-[10px] font-medium">Beranda</span>
            </a>
            <a href="#" class="flex flex-col items-center text-gray-300 hover:text-green-600 w-12 transition group">
                 <div class="mb-1"><i class="fas fa-receipt text-xl"></i></div>
                <span class="text-[10px] font-medium">Pesanan</span>
            </a>
            <div class="relative -top-8 group">
                <button @click="toggleCart()" class="bg-green-600 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg shadow-green-600/40 transform group-hover:scale-110 transition-all duration-300 ring-4 ring-white">
                    <i class="fas fa-shopping-basket text-xl"></i>
                </button>
            </div>
            <a href="#" class="flex flex-col items-center text-gray-300 hover:text-green-600 w-12 transition group">
                 <div class="mb-1"><i class="fas fa-wallet text-xl"></i></div>
                <span class="text-[10px] font-medium">Saldo</span>
            </a>
            <a href="{{ route('profile.index') }}" class="flex flex-col items-center text-gray-300 hover:text-green-600 w-12 transition group">
                 <div class="mb-1"><i class="fas fa-user text-xl"></i></div>
                <span class="text-[10px] font-medium">Profil</span>
            </a>
        </div>

        <div x-show="isCartOpen" style="display: none;" class="fixed inset-0 z-50 flex justify-center items-end sm:items-center pointer-events-none">
            <div x-show="isCartOpen" @click="isCartOpen = false" x-transition.opacity class="absolute inset-0 bg-black/40 backdrop-blur-sm pointer-events-auto"></div>

            <div x-show="isCartOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-3xl shadow-2xl max-h-[85vh] flex flex-col pointer-events-auto relative z-10 mb-0 sm:mb-4">
                
                <div class="w-full flex justify-center pt-3 pb-1">
                    <div class="w-12 h-1.5 bg-gray-200 rounded-full"></div>
                </div>

                <div class="px-5 pb-3 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-lg text-gray-800">Keranjang Kamu</h3>
                    <button @click="isCartOpen = false" class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 hover:bg-red-50 hover:text-red-500 flex items-center justify-center transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-5 overflow-y-auto flex-1">
                    <template x-if="cart.length === 0">
                        <div class="text-center py-12 flex flex-col items-center justify-center h-full">
                            <div class="bg-green-50 w-20 h-20 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-shopping-basket text-green-300 text-3xl"></i>
                            </div>
                            <h4 class="font-bold text-gray-800 mb-1">Keranjang Kosong</h4>
                            <p class="text-gray-400 text-xs">Yuk pesan sesuatu!</p>
                        </div>
                    </template>

                    <template x-for="(item, index) in cart" :key="index">
                        <div class="flex items-center gap-3 mb-4 p-2 rounded-xl hover:bg-gray-50 transition border border-transparent hover:border-gray-100 group/item">
                            <img :src="item.image" class="w-16 h-16 rounded-xl object-cover shadow-sm">
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-gray-800 line-clamp-1" x-text="item.name"></h4>
                                <p class="text-xs text-green-600 font-bold" x-text="formatRupiah(item.price)"></p>
                                <p class="text-[10px] text-gray-400 mt-1">Sisa Stok: <span x-text="item.stock - item.qty"></span></p>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                <div class="flex items-center bg-gray-50 rounded-lg border border-gray-200 h-8">
                                    <button @click="updateQty(item.id, -1)" class="w-7 h-full flex items-center justify-center text-gray-500 hover:text-red-500 font-bold">-</button>
                                    <span class="w-5 text-center text-xs font-bold text-gray-700" x-text="item.qty"></span>
                                    <button @click="updateQty(item.id, 1)" :disabled="item.qty >= item.stock" :class="item.qty >= item.stock ? 'text-gray-300' : 'text-green-600 hover:bg-white'" class="w-7 h-full flex items-center justify-center font-bold rounded-r-lg transition">+</button>
                                </div>

                                <button @click="removeFromCart(item.id)" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition shadow-sm border border-red-100">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="cart.length > 0" class="p-5 bg-gray-50 border-t border-gray-100 rounded-b-3xl">
                    <div class="flex justify-between text-sm font-bold text-gray-800 mb-4">
                        <span>Total Bayar</span>
                        <span x-text="formatRupiah(cartTotal)"></span>
                    </div>
                    <button class="w-full bg-green-600 text-white py-3.5 rounded-xl font-bold shadow-xl hover:bg-green-700 transition">
                        Bayar Sekarang
                    </button>
                </div>
            </div>
        </div>

    </div>

    <script>
        function kantinApp() {
            return {
                search: '',
                activeCategory: 'Semua',
                categories: ['Semua', 'Makanan', 'Makanan Beku', 'Minuman'],
                isCartOpen: false,
                cart: [],
                products: @json($products),
                
                get filteredProducts() {
                    return this.products.filter(item => {
                        const matchesSearch = item.name.toLowerCase().includes(this.search.toLowerCase());
                        const matchesCategory = this.activeCategory === 'Semua' || item.category === this.activeCategory;
                        return matchesSearch && matchesCategory;
                    });
                },

                get cartTotal() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },

                getCartQty(id) {
                    const item = this.cart.find(i => i.id === id);
                    return item ? item.qty : 0;
                },

                toggleCart() {
                    this.isCartOpen = !this.isCartOpen;
                },

                addToCart(product) {
                    if (product.stock <= 0) {
                        alert("Maaf, stok barang ini sudah habis!");
                        return;
                    }

                    const existingItem = this.cart.find(item => item.id === product.id);
                    
                    if (existingItem) {
                        if (existingItem.qty < product.stock) {
                            existingItem.qty++;
                        } else {
                            alert("Stok tidak mencukupi!");
                            return;
                        }
                    } else {
                        this.cart.push({ ...product, qty: 1 });
                    }
                    if (navigator.vibrate) navigator.vibrate(50);
                },

                updateQty(id, change) {
                    const itemIndex = this.cart.findIndex(item => item.id === id);
                    if (itemIndex > -1) {
                        const item = this.cart[itemIndex];
                        if (change > 0 && item.qty >= item.stock) {
                            alert("Maksimal stok tercapai!");
                            return;
                        }
                        item.qty += change;
                        if (item.qty <= 0) {
                            this.cart.splice(itemIndex, 1);
                        }
                    }
                },

                // FUNGSI BARU UNTUK MENGHAPUS ITEM
                removeFromCart(id) {
                    // Filter array cart untuk membuang item dengan ID tersebut
                    this.cart = this.cart.filter(item => item.id !== id);
                    // Efek getar
                    if (navigator.vibrate) navigator.vibrate(50);
                },

                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
                }
            }
        }
    </script>
</body>
</html>