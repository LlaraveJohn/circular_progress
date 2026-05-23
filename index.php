<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Animated Circular Progress</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<div class="container">
		<div class="circle" data-degree="84" data-color="#FF2972">
			<h2 class="number">84<span>%</span></h2>
			<h4>Html</h4>
		</div>
		<div class="circle" data-degree="58" data-color="#FEE800">
			<h2 class="number">58<span>%</span></h2>
			<h4>Html</h4>
		</div>
		<div class="circle" data-degree="95" data-color="#04FC43">
			<h2 class="number">95<span>%</span></h2>
			<h4>Html</h4>
		</div>
	</div>
	<script>
		document.addEventListener("DOMContentLoaded", function (event) {
			let circle = document.querySelectorAll('.circle');
			circle.forEach(function(progress){
				let degree = 0;
				var targetDegree = parseInt(progress.getAttribute('data-degree'));
				let color = progress.getAttribute('data-color');
				let	number = progress.querySelector('.number');

				var interval = setInterval(function(){
					degree += 1;
					if (degree > targetDegree) {
						clearInterval(interval);
						return;
					}
					progress.style.background = `conic-gradient(${color} ${degree}%, #222 0%)`;
					number.innerHTML = degree + '<span>%</span>';
					number.style.color = color;
				},30)
			})
		});
	</script>
</body>
</html>