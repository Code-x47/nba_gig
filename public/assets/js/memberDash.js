document.addEventListener("DOMContentLoaded", function () {
    const makePaymentBtn = document.querySelector(".btn-white");
    const paymentOptions = document.getElementById("paymentOptions");

    if (makePaymentBtn && paymentOptions) {
        makePaymentBtn.addEventListener("click", function (e) {
            e.preventDefault();

            if (paymentOptions.style.display === "none" || paymentOptions.style.display === "") {
                paymentOptions.style.display = "block";
                setTimeout(() => paymentOptions.classList.add("show"), 10);
            } else {
                paymentOptions.classList.remove("show");
                setTimeout(() => paymentOptions.style.display = "none", 600); // matches transition time
            }
        });
    }
});