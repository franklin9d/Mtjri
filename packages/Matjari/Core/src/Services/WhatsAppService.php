<?php

namespace Matjari\Core\Services;

use Matjari\Core\Models\Store;

/**
 * خدمة WhatsApp - WhatsApp Service
 * توليد روابط wa.me ورسائل تشيك آوت
 */
class WhatsAppService
{
    /**
     * تنسيق رقم الهاتف العراقي ليصبح متوافق مع wa.me
     * 07XXXXXXXXX  →  9647XXXXXXXXX
     *
     * @param string $phone
     * @return string
     */
    public function formatIraqiPhone(string $phone): string
    {
        // إزالة كل ما هو غير رقمي
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // إزالة الصفر البادئ إن وجد
        if (str_starts_with($phone, '07')) {
            $phone = substr($phone, 1); // أصبحت 7XXXXXXXXX
        }

        // إضافة كود الدولة 964 إذا لم يكن موجود
        if (!str_starts_with($phone, '964')) {
            $phone = '964' . $phone;
        }

        return $phone;
    }

    /**
     * توليد رابط wa.me كامل
     *
     * @param string $phone
     * @param string|null $message
     * @return string
     */
    public function generateLink(string $phone, ?string $message = null): string
    {
        $formattedPhone = $this->formatIraqiPhone($phone);
        $url = config('matjari.whatsapp.wa_base_url', 'https://wa.me/') . $formattedPhone;

        if ($message) {
            $url .= '?text=' . urlencode($message);
        }

        return $url;
    }

    /**
     * توليد رسالة طلب جديد من العميل للتاجر
     *
     * @param Store $store
     * @param array $orderData
     * @return string
     */
    public function generateOrderMessage(Store $store, array $orderData): string
    {
        $products = $orderData['products'] ?? [];
        $productsText = '';

        foreach ($products as $i => $product) {
            $productsText .= "▪ {$product['name']} × {$product['qty']} = " 
                          . number_format($product['subtotal']) . " د.ع\n";
        }

        $message = "🛒 *طلب جديد من متجر {$store->name}*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━\n\n";

        if (!empty($orderData['order_id'])) {
            $message .= "📋 رقم الطلب: #{$orderData['order_id']}\n\n";
        }

        $message .= "📦 *المنتجات:*\n{$productsText}\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "💰 الإجمالي: *" . number_format($orderData['total']) . " د.ع*\n\n";

        if (!empty($orderData['customer_name'])) {
            $message .= "👤 الاسم: {$orderData['customer_name']}\n";
        }
        if (!empty($orderData['customer_phone'])) {
            $message .= "📱 الهاتف: {$orderData['customer_phone']}\n";
        }
        if (!empty($orderData['governorate'])) {
            $message .= "🗺️ المحافظة: {$orderData['governorate']}\n";
        }
        if (!empty($orderData['city'])) {
            $message .= "🏙️ المدينة/المنطقة: {$orderData['city']}\n";
        }
        if (!empty($orderData['address'])) {
            $message .= "📍 العنوان: {$orderData['address']}\n";
        }
        if (!empty($orderData['landmark'])) {
            $message .= "🚩 أقرب نقطة دالة: {$orderData['landmark']}\n";
        }
        if (!empty($orderData['notes'])) {
            $message .= "\n📝 ملاحظات: {$orderData['notes']}\n";
        }

        $message .= "\n💳 طريقة الدفع: " . ($orderData['payment_method'] ?? 'الدفع عند الاستلام');
        $message .= "\n\nشكراً لكم 🌹";

        return $message;
    }

    /**
     * توليد رسالة استفسار عن منتج
     */
    public function generateProductInquiryMessage(Store $store, $product): string
    {
        $message = "السلام عليكم 🌹\n\n";
        $message .= "أرغب بالاستفسار عن المنتج التالي من متجر *{$store->name}*:\n\n";
        $message .= "📦 *{$product->name}*\n";

        if (!empty($product->price)) {
            $message .= "💰 السعر: " . number_format($product->price) . " د.ع\n";
        }
        if (!empty($product->url_key)) {
            $message .= "🔗 الرابط: " . url('/p/' . $product->url_key);
        }

        return $message;
    }

    /**
     * توليد رسالة استفسار عام للمتجر
     */
    public function generateStoreInquiryMessage(Store $store): string
    {
        $message = "السلام عليكم 🌹\n\n";
        $message .= "أرغب بالاستفسار عن منتجاتكم في متجر *{$store->name}*";
        return $message;
    }

    /**
     * توليد رسالة تأكيد طلب من التاجر للعميل
     */
    public function generateOrderConfirmationMessage(Store $store, $order): string
    {
        $message = "مرحباً بك 🌹\n\n";
        $message .= "تم استلام طلبك في متجر *{$store->name}*\n";
        $message .= "رقم الطلب: #{$order->id}\n";
        $message .= "حالة الطلب: قيد المراجعة\n\n";
        $message .= "سنتواصل معك قريباً لتأكيد التوصيل.\n\n";
        $message .= "شكراً لثقتك بنا ❤️";
        return $message;
    }

    /**
     * توليد رابط واتساب لمتجر معين (للزر العائم)
     */
    public function storeFloatingLink(Store $store): ?string
    {
        if (!$store->whatsapp_number) {
            return null;
        }

        return $this->generateLink(
            $store->whatsapp_number,
            $this->generateStoreInquiryMessage($store)
        );
    }
}
