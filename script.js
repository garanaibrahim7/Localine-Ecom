		const menuButton = document.querySelector('.menu-button');
		const menu = document.querySelector('.menu');
		const menuItems = document.querySelectorAll('.menu-block li a');
		const closeButton = document.querySelector('.close-button');

		menuButton.addEventListener('click', () => {
		  menu.classList.toggle('dropdown-active');
		});

		// Hide menu when clicking on a menu item or close button
		menuItems.forEach(item => {
		item.addEventListener('click', () => {
			menu.classList.remove('dropdown-active');
		});
		});

		closeButton.addEventListener('click', () => {
		menu.classList.remove('dropdown-active');
		});

		document.body.addEventListener("click", function(event) {
            // Perform your desired action here
            alert("You clicked anywhere on the page!");
        });