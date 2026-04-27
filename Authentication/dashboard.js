  
    fetch('dashboard_logic.php')
      .then(response => response.json())
      .then(data => {
        if (data.error) {
          
          window.location.href = "login.html";
        } else {
          document.getElementById("welcome").innerText = "Welcome "+data.name;
          document.getElementById("userId").innerText = data.id;
          document.getElementById("userEmail").innerText = data.email;
        }
      })
      .catch(err => console.error('Error fetching user data:', err));


    document.getElementById("logoutForm").addEventListener("submit", function (e) {
      e.preventDefault();
      fetch('logout.php', { method: 'POST' })
        .then(() => {
          window.location.href = 'login.html';
        });
    });
