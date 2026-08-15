<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useShopCart } from '@/composables/shop/useShopCart';
import { useShopUi } from '@/composables/shop/useShopUi';
import { useShopWishlist } from '@/composables/shop/useShopWishlist';
import { formatTaka } from '@/lib/shop/currency';
import { productShowUrl } from '@/lib/shop/product';
import type { ShopProduct } from '@/types/shop';

const { product } = defineProps<{
    product: ShopProduct;
}>();

const { addToCart, buyNow } = useShopCart();
const { showToast } = useShopUi();
const { toggleWish, isWishlisted: checkWishlisted } = useShopWishlist();

const isWishlisted = computed(() =>
    product.id ? checkWishlisted(product.id) : false,
);

const fullStars = Math.floor(product.rating);

function handleToggleWish(): void {
    toggleWish(product, showToast);
}

function handleAddToCart(): void {
    if (!product.id) return;
    addToCart(product.id, 1);
    showToast('Added to cart');
}

function handleBuyNow(): void {
    if (!product.id) return;
    buyNow(product.id, 1);
}
</script>

<template>
    <article class="group relative flex flex-col cursor-pointer">
        <!-- Image Area -->
        <div class="relative w-full overflow-hidden bg-[#f6f6f6] aspect-[3/4] mb-4">
            <Link :href="productShowUrl(product)" class="block h-full w-full">
                <img
                    :src="product.img"
                    :alt="product.name"
                    loading="lazy"
                    class="h-full w-full object-cover transition-transform duration-[2s] ease-out group-hover:scale-105"
                    :class="{ grayscale: !product.inStock }"
                />
                <!-- Subtle hover overlay -->
                <div class="absolute inset-0 bg-black/0 transition-colors duration-500 group-hover:bg-black/5"></div>
            </Link>

            <!-- Badges -->
            <div class="absolute top-3 left-3 flex flex-col gap-2">
                <span
                    v-if="!product.inStock"
                    class="bg-white/90 backdrop-blur-sm text-black text-[10px] font-bold tracking-[0.2em] px-3 py-1.5 uppercase shadow-sm"
                >Out of Stock</span>
                <span
                    v-else-if="product.tag"
                    class="bg-black text-white text-[10px] font-bold tracking-[0.2em] px-3 py-1.5 uppercase shadow-sm"
                >{{ product.tag }}</span>
            </div>

            <!-- Wishlist Icon -->
            <button
                type="button"
                aria-label="Add to wishlist"
                :aria-pressed="isWishlisted"
                class="absolute top-4 right-4 text-gray-400 transition-all duration-300 hover:text-black hover:scale-110 focus:outline-none"
                @click="handleToggleWish"
            >
                <svg
                    class="h-5 w-5 drop-shadow-sm"
                    :fill="isWishlisted ? 'black' : 'none'"
                    :stroke="isWishlisted ? 'black' : 'currentColor'"
                    viewBox="0 0 24 24"
                    stroke-width="1.5"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"
                    />
                </svg>
            </button>
            
            <!-- Quick Add to Cart (Slide up on hover) -->
            <div class="absolute bottom-0 left-0 right-0 translate-y-full transition-transform duration-300 ease-[cubic-bezier(0.2,1,0.2,1)] group-hover:translate-y-0 hidden lg:block">
                <button 
                    v-if="product.inStock" 
                    @click="handleAddToCart" 
                    class="w-full bg-black/90 backdrop-blur-md text-white text-[11px] font-semibold tracking-[0.2em] uppercase py-4 hover:bg-black transition-colors"
                >
                    Add to Cart
                </button>
            </div>
            
            <!-- Mobile Add to Cart (Icon in corner) -->
            <button 
                v-if="product.inStock" 
                @click="handleAddToCart" 
                class="absolute bottom-3 right-3 lg:hidden bg-white/90 backdrop-blur-sm rounded-full p-2.5 shadow-sm text-gray-900 active:scale-95 transition-transform"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
            </button>
        </div>

        <!-- Text Area (Minimalist) -->
        <div class="flex flex-col text-left px-1 mt-1">
            <Link :href="productShowUrl(product)">
                <h3 class="text-[14px] font-medium text-gray-900 group-hover:underline underline-offset-4 decoration-gray-300 transition-all">
                    {{ product.name }}
                </h3>
            </Link>
            
            <!-- Price -->
            <div class="mt-2 flex items-center gap-2.5">
                <span class="text-[14px] font-semibold" :class="product.oldPrice ? 'text-red-600' : 'text-gray-900'">
                    {{ formatTaka(product.price) }}
                </span>
                <span v-if="product.oldPrice" class="text-[12px] text-gray-400 line-through decoration-gray-300">
                    {{ formatTaka(product.oldPrice) }}
                </span>
            </div>
            
            <!-- Subtle Stars -->
            <div class="mt-2.5 flex items-center gap-0.5 opacity-60">
                <svg
                    v-for="star in 5"
                    :key="star"
                    class="h-2.5 w-2.5"
                    :class="star <= fullStars ? 'text-black' : 'text-gray-300'"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                >
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                <span class="text-[10px] text-gray-500 ml-1">({{ product.reviews }})</span>
            </div>
        </div>
    </article>
</template>
