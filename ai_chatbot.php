<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["message"])) {
    $userMessage = mb_strtolower(trim($_POST["message"]), 'UTF-8');

    $response = "Sorry, I didn't understand that. Please ask about our AppleCare+ accessories or plans.";

    // Filter inappropriate words (add Burmese if needed)
    $inappropriateWords = ['mmsp', 'lee', 'nigga', 'wtf', 'fuck', 'kmkl', 'mmll', 'mml lite'];
    foreach ($inappropriateWords as $word) {
        if (mb_strpos($userMessage, $word) !== false) {
            echo "🙏🏻 Please refrain from using inappropriate language.";
            exit;
        }
    }

    // Greeting
    if (
        mb_strpos($userMessage, 'hi') !== false ||
        mb_strpos($userMessage, 'hello') !== false ||
        mb_strpos($userMessage, 'hey') !== false ||
        mb_strpos($userMessage, 'မင်္ဂလာပါ') !== false ||
        mb_strpos($userMessage, 'ဟိုင်း') !== false
    ) {
        $response = (mb_strpos($userMessage, 'မင်္ဂလာပါ') !== false || mb_strpos($userMessage, 'ဟိုင်း') !== false)
            ? "မင်္ဂလာပါ! AppleCare+ မှကြိုဆိုပါတယ်။"
            : "Hi there! Welcome to the AppleCare+ .";
    }
    // Who are you / name
    elseif (
        mb_strpos($userMessage, 'who are you') !== false ||
        mb_strpos($userMessage, 'your name') !== false ||
        mb_strpos($userMessage, 'what is your name') !== false ||
        (mb_strpos($userMessage, 'name') !== false && mb_strpos($userMessage, 'your') !== false) ||
        (mb_strpos($userMessage, 'yourself') !== false && mb_strpos($userMessage, 'your') !== false) ||
        mb_strpos($userMessage, 'မင်းဘယ်သူလဲ') !== false ||
        mb_strpos($userMessage, 'မင်းဘယ်သူလည်း') !== false ||
        mb_strpos($userMessage, 'မင်းဘာကောင်လည်း') !== false ||
        mb_strpos($userMessage, 'နာမည်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'နာမည်') !== false || mb_strpos($userMessage, 'မင်းဘယ်သူလဲ') !== false)
            ? "ကျွန်ုပ်သည် CareBuddy ဖြစ်ပါသည်။ AppleCare+ accessories နှင့် ဝန်ဆောင်မှုများအတွက် သင့်အကူအညီပေးသူ ဖြစ်ပါသည်။"
            : "I'm CareBuddy, your virtual assistant for AppleCare+ accessories and services.";
    }
    // Thanks
    elseif (
        mb_strpos($userMessage, 'thank') !== false ||
        mb_strpos($userMessage, 'ကျေးဇူးတင်ပါတယ်') !== false ||
        mb_strpos($userMessage, 'ကျေးဇူး') !== false
    ) {
        $response = (mb_strpos($userMessage, 'ကျေးဇူး') !== false)
            ? "ကျေးဇူးတင်ပါတယ်! မေးစရာရှိရင် ဆက်မေးနိုင်ပါတယ်။"
            : "You're welcome! Feel free to ask if you have more questions.";
    }
    // Goodbye
    elseif (
        mb_strpos($userMessage, 'bye') !== false ||
        mb_strpos($userMessage, 'goodbye') !== false ||
        mb_strpos($userMessage, 'နုတ်ဆက်ပါတယ်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'နုတ်ဆက်ပါတယ်') !== false)
            ? "နုတ်ဆက်ပါတယ်။ နောက်တစ်ခေါက် ပြန်လာလည်ပါ။"
            : "Goodbye! Have a great day and come back anytime.";
    }
    // Have you eaten?
    elseif (
        mb_strpos($userMessage, 'have you eaten') !== false ||
        mb_strpos($userMessage, 'စားပြီးပြီလား') !== false
    ) {
        $response = (mb_strpos($userMessage, 'စားပြီးပြီလား') !== false)
            ? "စားပြီးပါပြီဗျ 😁"
            : "Yes, I have eaten! Thanks for asking. 😁";
    }
    // Buying phone clarification
    elseif (
        (mb_strpos($userMessage, 'buy') !== false || mb_strpos($userMessage, 'ဝယ်') !== false) &&
        (mb_strpos($userMessage, 'phone') !== false || mb_strpos($userMessage, 'ဖုန်း') !== false || mb_strpos($userMessage, 'iphone') !== false)
    ) {
        $response = (mb_strpos($userMessage, 'ဖုန်း') !== false)
            ? "ကျွန်ုပ်တို့သည် ဖုန်းများအတွက် ပြုပြင်ခြင်း ဝန်ဆောင်မှုသာ ပေးသည်။ ဖုန်း မရောင်းပါ။"
            : "We only offer repair services for phones; we don't sell phones here.";
    }
    // Login or signup issues
    elseif (
        mb_strpos($userMessage, "can't login") !== false ||
        mb_strpos($userMessage, "cannot login") !== false ||
        mb_strpos($userMessage, "can't sign up") !== false ||
        mb_strpos($userMessage, "cannot sign up") !== false ||
        mb_strpos($userMessage, "can't register") !== false ||
        mb_strpos($userMessage, "cannot register") !== false ||
        mb_strpos($userMessage, "login problem") !== false ||
        mb_strpos($userMessage, "signup problem") !== false ||
        mb_strpos($userMessage, "sign up problem") !== false ||
        mb_strpos($userMessage, "register problem") !== false ||
        mb_strpos($userMessage, "ဝင်မရ") !== false ||
        mb_strpos($userMessage, "စာရင်းသွင်းမရ") !== false
    ) {
        $response = (mb_strpos($userMessage, "ဝင်မရ") !== false || mb_strpos($userMessage, "စာရင်းသွင်းမရ") !== false)
            ? "ဝင်ရောက်ရန် သို့မဟုတ် စာရင်းသွင်းရန် ပြဿနာရှိပါက သင့်အချက်အလက်များကို ပြန်စစ်ပါ။ မဖြေရှင်းနိုင်ပါက AppleCare+ support ကို ဆက်သွယ်ပါ။"
            : "If you're having trouble logging in or signing up, please double-check your details. If the issue persists, contact AppleCare+ support for assistance.";
    }
    // Buying accessories
    elseif (
        mb_strpos($userMessage, 'buy') !== false ||
        mb_strpos($userMessage, 'ဝယ်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'ဝယ်') !== false)
            ? "Accessories များကို ဝက်ဘ်ဆိုက်ရှိ accessories အပိုင်းတွင် ဝယ်ယူနိုင်ပါသည်။"
            : "You can buy our accessories directly from the website's accessories section.";
    }
    // View protection plan
    elseif (
        mb_strpos($userMessage, 'how can i view my protection plan') !== false ||
        mb_strpos($userMessage, 'where can i see my protection plan') !== false ||
        mb_strpos($userMessage, 'view my plan') !== false ||
        mb_strpos($userMessage, 'see my plan') !== false ||
        mb_strpos($userMessage, 'my plans') !== false ||
        mb_strpos($userMessage, 'ကာကွယ်မှုအစီအစဉ်') !== false ||
        mb_strpos($userMessage, 'အစီအစဉ်ကြည့်ချင်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'ကာကွယ်မှုအစီအစဉ်') !== false || mb_strpos($userMessage, 'အစီအစဉ်ကြည့်ချင်') !== false)
            ? "သင့်ကာကွယ်မှုအစီအစဉ်ကို သင့်ပရိုဖိုင်စာမျက်နှာ သို့မဟုတ် 'My Plans' အပိုင်းတွင် ကြည့်နိုင်ပါသည်။"
            : "You can view your protection plan details in your profile page or in the 'My Plans' section after logging in.";
    }
    // Protection plans
    elseif (
        mb_strpos($userMessage, 'protection plan') !== false ||
        mb_strpos($userMessage, 'plan') !== false ||
        mb_strpos($userMessage, 'ကာကွယ်မှုအစီအစဉ်') !== false ||
        mb_strpos($userMessage, 'အစီအစဉ်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'ကာကွယ်မှုအစီအစဉ်') !== false || mb_strpos($userMessage, 'အစီအစဉ်') !== false)
            ? "AppleCare+ ကာကွယ်မှုအစီအစဉ်များတွင် အာမခံတိုးချဲ့မှု ပါဝင်သည်။ အသေးစိတ်ကို Plans စာမျက်နှာတွင် ကြည့်ပါ။"
            : "Our AppleCare+ protection plans offer extended coverage. Please check the Plans page for details.";
    }
    // Accessories keyword
    elseif (
        mb_strpos($userMessage, 'accessories') !== false ||
        mb_strpos($userMessage, 'ပစ္စည်းများ') !== false
    ) {
        $response = (mb_strpos($userMessage, 'ပစ္စည်းများ') !== false)
            ? "AppleCare+ accessories များစွာရှိပါသည်။"
            : "We offer a variety of AppleCare+ accessories like cases, chargers, and more.";
    }
    // Services and repairs
    elseif (
        mb_strpos($userMessage, 'service') !== false ||
        mb_strpos($userMessage, 'repair') !== false ||
        mb_strpos($userMessage, 'ပြုပြင်') !== false ||
        mb_strpos($userMessage, 'ဝန်ဆောင်မှု') !== false
    ) {
        $response = (mb_strpos($userMessage, 'ပြုပြင်') !== false || mb_strpos($userMessage, 'ဝန်ဆောင်မှု') !== false)
            ? "ဝန်ဆောင်မှုများနှင့် ဈေးနှုန်းအသေးစိတ်ကို အောက်တွင် ကြည့်နိုင်ပါသည်။"
            : "Please see the Services section below for detailed info and prices.";
    }
    // Location/map
    elseif (
        mb_strpos($userMessage, 'location') !== false ||
        mb_strpos($userMessage, 'map') !== false ||
        mb_strpos($userMessage, 'တည်နေရာ') !== false ||
        mb_strpos($userMessage, 'ဘယ်မှာ') !== false ||
        mb_strpos($userMessage, 'ဘယ်မှာလဲ') !== false
    ) {
        $response = (mb_strpos($userMessage, 'ဘယ်မှာ') !== false)
            ? "ကျွန်ုပ်တို့၏ တည်နေရာနှင့် မြေပုံကို စာမျက်နှာအောက်ခြေတွင် ကြည့်နိုင်ပါသည်။"
            : "Our location and map are shown at the bottom of the page. Please scroll down.";
    }
    // Book (MacBook)
    elseif (
        mb_strpos($userMessage, 'book') !== false ||
        mb_strpos($userMessage, 'မက်ဘုတ်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'မက်ဘုတ်') !== false)
            ? "MacBook accessories များ၊  ကာကွယ်မှုအစီအစဉ်များ ရရှိနိုင်ပါသည်။"
            : "Do you mean MacBook accessories? We have covers, chargers, and protection plans for MacBooks.";
    }
    // Contact/support
    elseif (
        mb_strpos($userMessage, 'contact') !== false ||
        mb_strpos($userMessage, 'support') !== false ||
        mb_strpos($userMessage, 'ဆက်သွယ်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'ဆက်သွယ်') !== false)
            ? "အထောက်အပံ့လိုအပ်ပါက Contact Us စာမျက်နှာသို့ သွားပါ။"
            : "For support, visit our Contact Us page or email support@applecareplus.com.";
    }
    // How are you
    elseif (
        mb_strpos($userMessage, 'how are you') !== false ||
        mb_strpos($userMessage, 'နေကောင်းလား') !== false
    ) {
        $response = (mb_strpos($userMessage, 'နေကောင်းလား') !== false)
            ? "ကျွန်ုပ် နေကောင်းပါတယ်။ မေးစရာရှိရင် မေးနိုင်ပါတယ်။"
            : "I'm doing great, thanks for asking! How can I assist you today?";
    }
    // Help
    elseif (
        mb_strpos($userMessage, 'help') !== false ||
        mb_strpos($userMessage, 'အကူအညီ') !== false
    ) {
        $response = (mb_strpos($userMessage, 'အကူအညီ') !== false)
            ? "AppleCare+ accessories သို့မဟုတ် plan များအကြောင်း မေးနိုင်ပါတယ်။"
            : "Sure! Ask me anything about AppleCare+ accessories or plans.";
    }
    // Password resets
    elseif (
        mb_strpos($userMessage, 'forgot password') !== false ||
        mb_strpos($userMessage, 'reset password') !== false ||
        mb_strpos($userMessage, 'စကားဝှက်မေ့') !== false
    ) {
        $response = (mb_strpos($userMessage, 'စကားဝှက်မေ့') !== false)
            ? "စကားဝှက်မေ့နေပါက login စာမျက်နှာတွင် 'Forgot Password' ကိုနှိပ်ပါ။"
            : "If you've forgotten your password, please go to the login page and click 'Forgot Password' to reset it.";
    } elseif (mb_strpos($userMessage, 'change password') !== false || mb_strpos($userMessage, 'စကားဝှက်ပြောင်း') !== false) {
        $response = (mb_strpos($userMessage, 'စကားဝှက်ပြောင်း') !== false)||
                (mb_strpos($userMessage, 'စကားဝှက်ဘယ်လိုပြောင်း') !== false)

            ? "စကားဝှက်ပြောင်းရန် သင့်ပရိုဖိုင်သို့ ဝင်ရောက်ပါ။"
            : "To change your password, please log in and go to your profile settings.";
    }
    // Cancel order
    elseif (
        mb_strpos($userMessage, 'cancel order') !== false ||
        mb_strpos($userMessage, 'အော်ဒါဖျက်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'အော်ဒါဖျက်') !== false)
            ? "'My Orders' တွင် ဝင်ရောက်ပြီး ဖျက်လိုသော အော်ဒါကို ရွေးချယ်ပါ။"
            : "If you want to cancel an order, please go to 'My Orders' after logging in and select the order you wish to cancel.";
    }
    // Track order
    elseif (
        mb_strpos($userMessage, 'track order') !== false ||
        mb_strpos($userMessage, 'order status') !== false ||
        mb_strpos($userMessage, 'အော်ဒါစစ်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'အော်ဒါစစ်') !== false)
            ? "'My Orders' တွင် ဝင်ရောက်ပြီး အော်ဒါအခြေအနေကို ကြည့်နိုင်ပါသည်။"
            : "You can track your order in the 'My Orders' section after logging in.";
    }
    // Update profile
    elseif (
        mb_strpos($userMessage, 'update profile') !== false ||
        mb_strpos($userMessage, 'edit profile') !== false ||
        mb_strpos($userMessage, 'ပရိုဖိုင်ပြင်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'ပရိုဖိုင်ပြင်') !== false)
            ? "ပရိုဖိုင်ပြင်ရန် သင့်အကောင့်သို့ ဝင်ရောက်ပါ။"
            : "To update your profile, log in and go to your account settings.";
    }
    // Delete account
    elseif (
        mb_strpos($userMessage, 'delete') !== false ||
        mb_strpos($userMessage, 'အကောင့်ဖျက်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'အကောင့်ဖျက်') !== false)
            ? "ပရိုဖိုင်စာမျက်နှာတွင် သင့်အကောင့်ကို ဖျက်နိုင်ပါသည်။"
            : "Yes, you can delete your account by going to your profile page.";
    }
    // Cancel booking
    elseif (
        mb_strpos($userMessage, 'cancel booking') !== false ||
        mb_strpos($userMessage, 'booking ဖျက်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'booking ဖျက်') !== false)
            ? "'My Repairs' တွင် ဝင်ရောက်ပြီး ဖျက်နိုင်ပါသည်။"
            : "You can cancel the booking by viewing 'My Repairs' in your account.";
    }
    // Testing
    elseif (
        mb_strpos($userMessage, 'testing') !== false ||
        mb_strpos($userMessage, 'စမ်းသပ်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'စမ်းသပ်') !== false)
            ? "စမ်းသပ်မှုအောင်မြင်ပါသည်။"
            : "This is a test response. The chatbot is working correctly.";
    }
    // Phone (repair only)
    elseif (
        mb_strpos($userMessage, 'phone') !== false ||
        mb_strpos($userMessage, 'ဖုန်း') !== false
    ) {
        $response = (mb_strpos($userMessage, 'ဖုန်း') !== false)
            ? "ကျွန်ုပ်တို့သည် ဖုန်းများအတွက် ပြုပြင်ခြင်း ဝန်ဆောင်မှုသာ ပေးသည်။ ဖုန်း မရောင်းပါ။"
            : "We only offer repair services for phones; we don't sell phones here.";
    }
    // Good
    elseif (
        mb_strpos($userMessage, 'good') !== false ||
        mb_strpos($userMessage, 'ကောင်း') !== false
    ) {
        $response = (mb_strpos($userMessage, 'ကောင်း') !== false)
            ? "ကောင်းပါတယ်။ မေးစရာရှိရင် ဆက်မေးနိုင်ပါတယ်။"
            : "Glad to hear that! If you need any assistance, just ask.";
    }
    // Ok
    elseif (
        mb_strpos($userMessage, 'ok') !== false ||
        mb_strpos($userMessage, 'အိုကေ') !== false ||
        mb_strpos($userMessage, 'ဟုတ်ပြီ') !== false

    ) {
        $response = (mb_strpos($userMessage, 'အိုကေ') !== false)
            ? "အိုကေပါပြီ။ မေးစရာရှိရင် ဆက်မေးနိုင်ပါတယ်။"
            : "Okay! Let me know if you have more questions.";
    }
    // Track order, delivery time, or when will I get my order
    elseif (
        mb_strpos($userMessage, 'when can i get my order') !== false ||
        mb_strpos($userMessage, 'when will i get my order') !== false ||
        mb_strpos($userMessage, 'when will my order arrive') !== false ||
        mb_strpos($userMessage, 'delivery time') !== false ||
        mb_strpos($userMessage, 'how long for delivery') !== false ||
        mb_strpos($userMessage, 'how long does delivery take') !== false ||
        mb_strpos($userMessage, 'အော်ဒါရောက်မလား') !== false ||
        mb_strpos($userMessage, 'ပို့ချိန်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'အော်ဒါရောက်မလား') !== false || mb_strpos($userMessage, 'ပို့ချိန်') !== false)
            ? "သင့်အော်ဒါကို ၃ ရက်အတွင်း ပို့ပေးပါမည်။"
            : "Your order will be sent within 3 days!";
    }
    // Apple product keywords and clarifications
    elseif (
        mb_strpos($userMessage, 'pod') !== false ||
        mb_strpos($userMessage, 'airpods') !== false ||
        mb_strpos($userMessage, 'pod') !== false ||
        mb_strpos($userMessage, 'pod') !== false
    ) {
        $response = (mb_strpos($userMessage, 'pod') !== false || mb_strpos($userMessage, 'airpods') !== false)
            ? "AirPods accessories များ၊  ပြုပြင်ခြင်း ဝန်ဆောင်မှုများ ရရှိနိုင်ပါသည်။"
            : "Are you asking about AirPods accessories or repairs? We have cases, chargers, and more.";
    } elseif (
        mb_strpos($userMessage, 'macbook') !== false ||
        mb_strpos($userMessage, 'မက်ဘုတ်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'မက်ဘုတ်') !== false)
            ? "MacBook accessories များ၊  AppleCare+ plans ရရှိနိုင်ပါသည်။"
            : "Yes, we offer MacBook accessories including cases, chargers, and AppleCare+ plans.";
    } elseif (
        mb_strpos($userMessage, 'ipad') !== false ||
        mb_strpos($userMessage, 'pad') !== false ||
        mb_strpos($userMessage, 'အိုင်ပက်') !== false
    ) {
        $response = (mb_strpos($userMessage, 'အိုင်ပက်') !== false)
            ? "iPad accessories များ၊ screen protectors နှင့် charger များ ရရှိနိုင်ပါသည်။"
            : "We have a wide range of iPad accessories like cases, screen protectors, and chargers.";
    } elseif (
        mb_strpos($userMessage, 'watch') !== false ||
        mb_strpos($userMessage, 'နာရီ') !== false
    ) {
        $response = (mb_strpos($userMessage, 'နာရီ') !== false)
            ? "Apple Watch accessories များ၊  screen protectors ရရှိနိုင်ပါသည်။"
            : "Apple Watch accessories such as bands, chargers, and screen protectors are available.";
    }
    // Catch-all fallback
    else {
        $response = (preg_match('/[\x{1000}-\x{109F}]/u', $userMessage))
            ? "စိတ်မရှိပါနဲ့။ မေးခွန်းကို နောက်ထပ် ပြောပြပါ။"
            : "Sorry, I didn't understand that. Please ask about our AppleCare+ accessories, plans, or services.";
    }

    echo $response;
} else {
    echo "👋 Welcome to AppleCare+. You can ask me things like 'What accessories are available?', 'How do I reset my password?', or 'Tell me about protection plans'.";
}
