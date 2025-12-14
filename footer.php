
<!-- Footer -->
<div class="container-fluid px-0 ">
  <footer class="page-footer font-small unique-color-dark fix-bottom">

    <div style="background-color: black;">
      <div class="container-fluid">


        <!-- footer mobile -->
          <div class="footermobile pt-5 pb-2">
              
              <a href="list.php" class="mx-5">
                <img src="img/home.png" alt="home" width=30 height=30 > 
              </a>
              
                          <?php 
                            
                            if (isset($_SESSION['pseudo_noor']) && $_SESSION['pseudo_noor'])
                        
                            {
                                
                                echo '<a href="deconnexion.php" class="mx-4"><img src="img/login2.png" alt="login" width=30 height=30 ></a>';
                            }
                            else 
                            {
                            ?>

                            <a href="connexion/connexion.php">
                            <?=  '<img src="img/login.png" alt="login" width=30 height=30 > ' ;

                              } ?> </a>
                
              
              <a href="favoris.php" class="mx-5">
                <img src="img/heart2.png" alt="favoris" width=30 height=30 > 
              </a>
              <a href="panier.php" class="mx-4">
                <img src="img/monpanier.png" alt="login" width=30 height=30 > 
              </a>
      
            <hr class="bg-warning">
          </div>

        <!-- menu footer mobile  -->
          <div class="footermobile2 pt-5 pb-2 ">
            
          
              <a href="contact.php" class="mx-4 text-warning">
                Contactez-nous 
              </a>
              

              <a href="faq.php" class="mx-4 text-warning">
                FAQ
              </a>
              
              <a href="apropos.php" class="mx-3 text-warning">
                A propos de nous
              </a>
      
          </div>
        <!-- Grid row-->
        <div class="row py-3 d-flex align-items-center px-5 footernormal1" style="background:linear-gradient(90deg, rgba(5,5,4,1) 5%, rgba(255,196,0,1) 100%)">
          
          <div class="col-md-4 col-lg-3 text-right  mb-4 mb-md-0 footernormal">  
          </div> 
            <!-- Grid column -->
            <div class="col-md-2 col-lg-2 text-left  mb-4 mb-md-0 footernormal ">
              <a class="mb-0 text-white " href="#">Frais d'envoi</a>
            </div>
            <div class="col-md-2 col-lg-2 text-center  mb-4 mb-md-0 footernormal">
              <a class="mb-0 text-white " href="#">FAQ </a>
            </div> 
            <div class="col-md-2 col-lg-2 text-right  mb-4 mb-md-0 footernormal">
              <a class="mb-0 text-white " href="#">Blog </a>
            </div> 
          <!-- Grid column -->

        </div>
        <!-- Grid row-->
       
        

      </div>
  </div>


  <!-- Copyright -->
  <div class="footer-copyright text-center py-5 text-white " style="background:black;">© 2020 Copyright:
    <a href="#"> noor.fr</a>
  </div>
  <!-- Copyright -->

</footer>
<!-- Footer -->








<a id="upb" onclick="up();">

  <img src="img/arrow.png" width=30; height=30; style="border-radius: 50%;">
</a>

<script type="text/javascript">

function up(){


    window.scrollTo({
      top: 0,
      left: 0,
      behavior: 'smooth'
      });
    }

$(document).ready(

        function() {

            $('#categorie').change(function()
            {
              this.form.submit();
            });

            $('#sous_categorie').change(function()
            {
              this.form.submit();
            });

            $('#menulist').hide();
            $("#listfemme").hide();
            $("#listhomme").hide();
            $("#listaccessoire").hide();

            $("#stylefemme").mouseenter(function(){

                $("#listfemme").slideToggle();

            });
            $("#stylefemme").mouseup(function(){

                $("#listfemme").slideToggle();

                });
            $("#stylehomme").mouseenter(function(){

              $("#listhomme").slideToggle();

            });

            $("#stylehomme").mouseup(function(){

              $("#listhomme").slideToggle();

              });
            $("#accessoire").mouseenter(function(){

               $("#listaccessoire").slideToggle();

            });

            $("#accessoire").mouseup(function(){

              $("#listaccessoire").slideToggle();

              });
              $('#upb').hide();

            $(window).scroll(function () {
            if ($(this).scrollTop() >800) {
              $("#upb").show();
            }
            else {
              $("#upb").hide();
            }
            });

            $("#iconmenu").click(function(){

                $("#menulist").slideToggle();

                });

                // changement des images :

                $('.imageliste').mouseover(function(){
                
                
                var id=$(this).attr('id');

                // console.log(id);
                $('img', this).attr('src',"upload/img/"+id);
                
            });

            
            $('.imageliste').mouseout(function(){
                
                
                var id=$('img', this).attr('id');

                // console.log('photo1 is '+ id);
                $('img', this).attr('src',"upload/img/"+id);
                
            });


            $('.img2').click(function(){

              var id=$('img', this).attr('id');
              var id2=$('.img1 img').attr('id')

              console.log('photo1 is '+ id);
              $('img', this).attr('src',"upload/img/"+id);
              $('.img1 img').attr('src',"upload/img/"+id2);

            });
            
            $('#img2').click(function(){

                

                });

            $('.modifier').click(function(){
              this.form.submit();
            })

        });



</script>




<!-- javascript bootstrap -->
    
<!-- <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script> -->

</body>
</html>