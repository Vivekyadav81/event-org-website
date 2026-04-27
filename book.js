
document.getElementById("BookForm").addEventListener("submit", function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch("book.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(result => {
        let popup = document.getElementById("popupMsg");
        popup.style.display = "block";
        popup.innerHTML = result;

        if(result.includes("success")){
            popup.style.background = "#d4edda";
            popup.style.color = "#155724";
            this.reset();

           alert("Booking successful You will be redirected in 5 seconds.");

                     setTimeout(() => {
                     window.location.href = "index.html";
                             }, 5000);






        }else{
            popup.style.background = "#f8d7da";
            popup.style.color = "#721c24";
        }
    });
});
