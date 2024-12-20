<footer class="topnav navbar navbar-light bg-white">
     <small class="nav-link text-muted mr-auto">Copyright &copy; Team<sup>3</sup> SIB CGS Batch 6 2024</small>
     
     <div class="text-muted">
          <small id="clock"></small> WIB
     </div>
</footer>

<script>
     function updateClock() {
          var now = new Date();
          var hours = now.getHours().toString().padStart(2, '0');
          var minutes = now.getMinutes().toString().padStart(2, '0');
          var seconds = now.getSeconds().toString().padStart(2, '0');
          
          var timeString = hours + ":" + minutes + ":" + seconds;
          
          document.getElementById('clock').textContent = timeString;
     }

     setInterval(updateClock, 1000);
     updateClock();
</script>