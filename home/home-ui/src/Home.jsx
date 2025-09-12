
import './Home.css';
import Header from './components/header.jsx';

function Home() {
	return (
		<>
			<Header />
			<main className="home-main">
				<div className="home">
					<h1>LOST</h1>
					<p>Your one-stop solution for reporting and finding lost items.</p>
				</div>
				<div className="search-section">
					<input type="text" placeholder="Search for lost items..." className="search-input" />
					<button className="search-button">Search</button>
				</div>
			
			</main>
		</>
	);
}


 
export default Home