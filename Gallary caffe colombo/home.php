<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/add_cart.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
   <style>

      body{

       /* width: 100%;
       height: 100vh; */
       background: linear-gradient(0deg,#272635,#7B4B94,#7D82B8,#B7E3CC,#C4FFB2,#E8E9F3);
       animation: color 12s ease-in-out infinite;
       
      } 

      .hero{
         background: linear-gradient(0deg, #000,#d2001a,,#7462ff);
         width: 100%;
         height: 100vh;
         

      }

      .category{
          background: linear-gradient(45deg,#D7B9D5,#C4F5FC,#fff); 
         /* background-color:#CECECE ; */
         width: 100%;
         height: 100vh;

      }

      header{
      position: sticky;
      width: 100%;
      top: 0;
      right: 0;
      z-index: 1000;
      /* align-items: center; */
      justify-content: space-between;
      padding: 2rem 9%;
      backdrop-filter: blur(20px);
      transition: all 0.5s ease;
      }

      .products{
         /* background-color: #ADEEE3; */
         background: linear-gradient(30deg,#D7B9D5,#CBF7ED,#fff);

      }

   </style>

</head>
<body>

<?php include 'components/user_header.php'; ?>



 <section class="hero">
   

   <div class="swiper hero-slider">

      <div class="swiper-wrapper">

      <div class="swiper-slide slide">
            <div class="content">
               <span>Italian Foods</span>
               <h3>margherita pizza </h3>
               <a href="menu.php" class="btn">see menus</a>
            </div>
            <div class="image">
               <img src="images/products/margherita-pizza0.jpg" alt="">
            </div>
         </div>

        <div class="swiper-slide slide">
            <div class="content">
               <span>Sri lankan Foods</span>
               <h3 > Seafood Fried Rice</h3>
               <a href="menu.php" class="btn">see menus</a>
            </div>
            <div class="image">
               <img src="images/steamed-rice-with-seafood-.jpg" alt="">
            </div>
          </div>

         

         <div class="swiper-slide slide">
            <div class="content">
               <span>Chinese Food</span>
               <h3>chinese nooldles</h3>
               <a href="menu.php" class="btn">see menus</a>
            </div>
            <div class="image">
               <img src="images/elevated-view-fried-stir-noodles.jpg" alt="">
            </div>
         </div>

      </div>

      <div class="swiper-pagination"></div> 

   </div>

</section>

<section class="category">

   <h1 class="title">food category</h1>

   <div class="box-container">

      <a href="category.php?category=fast food" class="box">
         <img src="images/cat-1.png" alt="">
         <h3>fast food</h3>
      </a>

      <a href="category.php?category=main dish" class="box">
         <img src="images/cat-2.png" alt="">
         <h3>main dishes</h3>
      </a>

      <a href="category.php?category=Ithlian Food" class="box">
         <img src="images/cat-3 (2).png" alt="">
         <h3>Ithlian Food</h3>
      </a>

       <a href="category.php?category=Chinese Food" class="box">
         <img src="images/cat-4 (2).png" alt="">
         <h3>Chinese Food</h3>
      </a>

      <a href="category.php?category=Sri lankan Food" class="box">
         <img src="images/biryani.png" alt="">
         <h3>Sri lankan Food</h3>
      </a>

      <a href="category.php?category=Hot Drinks" class="box">
         <img src="images/coffee.png" alt="">
         <h3>Hot Drinks</h3>
      </a>

      <a href="category.php?category=Cool drinks" class="box">
         <img src="images/drink.png" alt="">
         <h3>Cool drinks</h3>
      </a>

      <a href="category.php?category=Desert" class="box">
         <img src="images/soft-serve.png" alt="">
         
         <h3>Desert</h3>
      </a> 

   </div>

</section>




<section class="products">

   <h1 class="title">Most Recent Dishes
   </h1>

   <div class="box-container">

      <?php
         $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 6");
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
      ?>
      <form action="" method="post" class="box">
         <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
         <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
         <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
         <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
         <a href="quick_view.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
         <button type="submit" class="fas fa-shopping-cart" name="add_to_cart"></button>
         <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
         <a href="category.php?category=<?= $fetch_products['category']; ?>" class="cat"><?= $fetch_products['category']; ?></a>
         <div class="name"><?= $fetch_products['name']; ?></div>
         <div class="flex">
            <div class="price"><span>RS.</span><?= $fetch_products['price']; ?></div>
            <input type="number" name="qty" class="qty" min="1" max="99" value="1" maxlength="2">
         </div>
      </form>
      <?php
            }
         }else{
            echo '<p class="empty">no products added yet!</p>';
         }
      ?>

   </div>

   <div class="more-btn">
      <a href="menu.php" class="btn">Viwe all</a>
   </div>

</section>


















<?php include 'components/footer.php'; ?>


<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

<script>

var swiper = new Swiper(".hero-slider", {
   loop:true,
   grabCursor: true,
   effect: "flip",
   pagination: {
      el: ".swiper-pagination",
      clickable:true,
   },
});

</script>

</body>
</html>