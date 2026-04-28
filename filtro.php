<!DOCTYPE html>
<html lang="es">

	<!-- <head>
		<title>Filtrando elementos por categorias</title>
	
		<link rel="stylesheet" href="css/filtros.css">
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">
	
		<script src="JS/jquery-3.2.1.js"></script>
		<script src="JS/filtro.js"></script>
	</head> -->
	
<?php include 'GENERAL/head.php'; ?>


<body>

<?php include 'GENERAL/header.php'; ?>

	<div class="wrap">
		<h1>Escoge un producto</h1>
		<div class="store-wrapper">
			<div class="category_list">
				<a href="#" class="category_item" category="all">Todo</a>
				<a href="#" class="category_item" category="Hoteles">Hoteles y Hosterias</a>
				<a href="#" class="category_item" category="Restaurant">Restaurant</a>
				<a href="#" class="category_item" category="BarDiscoteca">Bar - Discotecas</a>
				<a href="#" class="category_item" category="Paradores">Paradores</a>
				<a href="#" class="category_item" category="DepExt">Deportes Ext</a>
				<a href="#" class="category_item" category="OpeTur">Operadores T</a>
			</div>
			<section class="products-list">

<!-- CATEGORIA RESTAURANT  products-list .product-item-->

				<div class="product-item" category="Restaurant">
					<img src="ImgFiltro/PLI.jpg" alt="">
					<a href="https://www.facebook.com/laitalianapizza">La Italiana Pizza</a>
				</div>

<!-- CATEGORIA BAR Discotecas  products-list .product-item-->

				<div class="product-item" category="BarDiscoteca">
					<img src="ImgFiltro/Arazha.jpg" alt="">
					<a href="https://www.facebook.com/ArazhaDiscotecaBar">Arazhá Discoteca</a>
				</div>

<!-- CATEGORIA HOTELES -->
				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/PiedraAmazonica"> <img src="ImgFiltro/PA.jpg" alt="">  <br> Piedra Amazonica</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/profile.php?id=100083340160964"> <img src="ImgFiltro/LogoVP.png" alt="">  <br> My House in Macas</a>
				</div>
				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/wakan.ea"> <img src="ImgFiltro/Wakan.jpg" alt="">  <br>Wakan Espírutu Amazónica</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/HotelLaHeliconea"> <img src="ImgFiltro/LogoHH.png" alt="">  <br> Hotel Heliconia</a>
				</div>
				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/HotelSplenditMacas"> <img src="ImgFiltro/Splendit.jpg" alt=""> <br> Hotel Splendit</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/hotelmanzanarealec"> <img src="ImgFiltro/MR.jpg" alt=""> <br> Hotel Manzana Real</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="sanandres.html"> <img src="ImgFiltro/SA.jpg" alt=""> <br> Hosteria San Andres</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/angeleshotelmacasms"> <img src="ImgFiltro/LA.jpg" alt=""> <br> Hotel los Angeles</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/hostalonixkala"> <img src="ImgFiltro/OK.jpg" alt=""> <br> Hotel Onix Kala</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/HotelNivel5"> <img src="ImgFiltro/Nivel5.jpg" alt=""> <br> Hotel Nivel5</a>
				</div>

				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/HostalLosCopales"> <img src="ImgFiltro/HLC.jpg" alt=""> <br> Hotel los Copales</a>
				</div>
				<div class="product-item" category="Hoteles">
					<a target="_blank" href="https://www.facebook.com/pages/Lucelinda-Hosteria/128477807322983"> <img src="ImgFiltro/HL.jpg" alt=""> <br> Hosteria Lucelinda</a>
				</div>

<!-- CATEGORIA PARADORES -->
				<div class="product-item" category="Paradores">
					<img src="ImgFiltro/LogoVP.png" alt="">
					<a href="#">My House in Macas</a>
				</div>

<!-- CATEGORIA OPERADORES TURISTICOS -->
				<div class="product-item" category="OpeTur">
					<img src="ImgFiltro/LogoAV.png" alt="">
					<a href="https://www.amazoniaviajes.com/">Amazonia Viajes</a>
				</div>

				
				<div class="product-item" category="OpeTur">
					<img src="ImgFiltro/LS.jpg" alt="">
					<a href="https://www.facebook.com/tsuirimtravel">Tsuirim viajes</a>
				</div>


				<div class="product-item" category="Paradores">
					<img src="ImgFiltro/LogoFP.png" alt="">
					<a href="#">Finca Maria Merenciana</a>
				</div>


				<div class="product-item" category="DepExt">
					<img src="ImgFiltro/LogoLCh.png" alt="">
					<a href="https://chiguaza.com/">Laberintos del Chiguaza</a>
				</div>
				<div class="product-item" category="monitores">
					<img src="ImgFiltro/" alt="">
					<a href="#">Libre</a>
				</div>


				<div class="product-item" category="audifonos">
					<img src="ImgFiltro/" alt="">
					<a href="#">Libre</a>
				</div>



			</section>
		</div>
	</div>

	<?php include 'GENERAL/footer.php'; ?>

	<script src="JS/jquery-3.2.1.js"></script>
		<script src="JS/filtro.js"></script>

</body>

</html>