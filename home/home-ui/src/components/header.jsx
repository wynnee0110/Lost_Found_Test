import './header.css';

function Header() {
	return (
		<header className="header">
			<div className="header-container">
				<nav className="header-nav">
					<ul>
						<li><a href="/">Home</a></li>
						<li><a href="/about">About</a></li>
						<li><a href="/contact">Contact</a></li>
					</ul>
				</nav>
			</div>
		</header>
	);
}

export default Header;