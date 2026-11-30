
<style type="text/css">
	:root {
        --clr-1:81, 223, 207;
    --clr-2:00, 138, 106;
    --clr-3:0, 128, 128;
    --clr-4:0, 43, 91;
    --clr-5:188, 108, 37;
    --dark-color:0, 0, 0;
    --light-color:255, 255, 255;}
</style>
<!-- Start of LiveChat (www.livechat.com) code -->
<!--<link rel="preconnect" href="https://www.livechat.com/"> <link rel="dns-prefetch" href="https://www.livechat.com/">-->
<!--<script>-->

<!--   window.__lc=window.__lc||{},window.__lc.license=18794649,window.__lc.integration_name="manual_onboarding",window.__lc.product_name="livechat",function(n,t,c){function e(n){return l._h?l._h.apply(null,n):l._q.push(n)}var l={_q:[],_h:null,_v:"2.0",on:function(){e(["on",c.call(arguments)])},once:function(){e(["once",c.call(arguments)])},off:function(){e(["off",c.call(arguments)])},get:function(){if(!l._h)throw Error("[LiveChatWidget] You can't use getters before load.");return e(["get",c.call(arguments)])},call:function(){e(["call",c.call(arguments)])},init:function(){var n=t.createElement("script");n.async=!0,n.type="text/javascript",n.src="https://cdn.livechatinc.com/tracking.js",t.head.appendChild(n)}};n.__lc.asyncInit||l.init(),n.LiveChatWidget=n.LiveChatWidget||l}(window,document,[].slice);-->
<!--</script>-->
<!--<noscript><a href="https://www.livechat.com/chat-with/18794649/" rel="nofollow">Chat with us</a>, powered by <a href="https://www.livechat.com/?welcome" rel="noopener nofollow" target="_blank">LiveChat</a></noscript>-->

<!--<script>-->
<!--    let eventCounter=0;function onNewEvent(e){1!=++eventCounter&&"message"===e.type&&LiveChatWidget.call("maximize")}LiveChatWidget.on("new_event",onNewEvent);-->
     
<!--   $(document).ready(function(){$(".chat, .chatt").click(function(){LiveChatWidget.call("maximize")})});-->

<!--    </script>-->
<!--<style>-->
<!--    #chat-widget-container{-->
<!--        max-height:500px !Important;-->
<!--    }-->
<!--</style>-->
<!-- End of LiveChat code -->

<link rel="preconnect" href="https://cdnjs.cloudflare.com"> <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/18.2.1/js/intlTelInput-jquery.min.js" integrity="sha512-sVhsc+r7sEickzS6LohO+VDVv2ler/3QY7op8ScWV8KVLLq+m1WAl6uplr/YHmqI0L0j99ehNRh2cIwn7zXcdg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/18.2.1/js/utils.min.js"></script>
<script>
    $(document).ready(function(){$("input[name='phone_display']").each(function(){var t=$(this);t.intlTelInput({utilsScript:"https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/18.2.1/js/utils.js",geoIpLookup:function(t){$.get("https://ipinfo.io",function(){},"jsonp").always(function(i){t(i&&i.country?i.country:"us")})},initialCountry:"auto",separateDialCode:!0}),t.on("countrychange",function(){var t=$(this).intlTelInput("getSelectedCountryData"),i=t.dialCode,a=t.iso2,e=intlTelInputUtils.getExampleNumber(a,0,0),n=intlTelInputUtils.formatNumber(e,a,intlTelInputUtils.numberFormat.NATIONAL),l=n.replace(/[0-9]/g,"0"),s=l.length,o=l.replace(/[^0]/g,"").length;console.log("Country:",a,"| Dial:",i,"| Example:",n,"| Mask:",l,"| Mask Length:",s,"| Digits:",o),$(this).val("").mask(l,{placeholder:n}).data("exact-digits",o).data("country-iso2",a).removeAttr("maxlength").removeAttr("minlength").attr("minlength",s).attr("maxlength",s)}),t.on("input",function(){var t=$(this);t.val().replace(/\D/g,"").length<(t.data("exact-digits")||0)?t.removeClass("is-valid").addClass("is-invalid"):t.removeClass("is-invalid").addClass("is-valid")})}),$("form").on("submit",function(t){var i=$(this),a=i.find("input[name='phone_display']"),e=i.find("input[name='phone']");if(0===a.length)return!0;var n=a.intlTelInput("getNumber"),l=a.data("country-iso2"),s=a.val().replace(/\D/g,"").length,o=a.data("exact-digits")||0;if(e.val(n),!intlTelInputUtils.isValidNumber(n,l)||s!==o)return t.preventDefault(),t.stopPropagation(),a.removeClass("is-valid").addClass("is-invalid"),0===a.siblings(".invalid-feedback").length&&a.after('<div class="invalid-feedback">Please enter a valid phone number.</div>'),a.focus(),!1;a.removeClass("is-invalid").addClass("is-valid")})});
</script>
<style>.invalid-feedback {position: absolute;top: 65%;left: 0;background: #ffd73d;padding: 3px;color: #000000;font-size: 14px;box-shadow: 0 13px 26px #0000006e;}</style>


<?php
$output = ob_get_flush();
if (!empty($cachefile)) {
	file_put_contents($cachefile, $output);
}
?>
</body>



</html>