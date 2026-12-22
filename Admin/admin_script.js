let navbar = document.querySelector('.header .flex .navbar');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
   profile.classList.remove('active');
}

let profile = document.querySelector('.header .flex .profile');

document.querySelector('#user-btn').onclick = () =>{
   profile.classList.toggle('active');
   navbar.classList.remove('active');
}

window.onscroll = () =>{
   navbar.classList.remove('active');
   profile.classList.remove('active');
}

document.querySelectorAll('.delete-btn').forEach(btn => {
   btn.addEventListener('click', function (e) {
       const confirmDelete = confirm('Are you sure you want to delete this order?');
       if (!confirmDelete) {
           e.preventDefault(); // Prevent navigation if user cancels
       }
   });
});
