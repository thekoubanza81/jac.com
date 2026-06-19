<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>Contact | JAC</title>

        <?php require('./ressources/code/html/head.html'); ?>
        
<!--

Tooplate 2127 Little Fashion

https://www.tooplate.com/view/2127-little-fashion

-->
    </head>
    
    <body>

        <section class="preloader">
            <div class="spinner">
                <span class="sk-inner-circle"></span>
            </div>
        </section>
    
        <main>

            <?php require('./ressources/code/html/header.html'); ?>

            <header class="site-header section-padding-img site-header-image">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-10 col-12 header-info">
                            <h1>
                                <span class="d-block text-primary">Heureux de</span>
                                <span class="d-block text-dark">vous entendre</span>
                            </h1>
                        </div>
                    </div>
                </div>

                <img src="./ressources//images/header/positive-european-woman-has-break-after-work.jpg" class="header-image img-fluid" alt="">
            </header>

            <section class="contact section-padding">
                <div class="container">
                    <div class="row">
                        
                        <div class="col-lg-6 col-12">
                            <h2 class="mb-4">Contactez-<span>nous</span></h2>

                            <form class="contact-form me-lg-5 pe-lg-3" role="form">

                                <div class="form-floating">
                                    <input type="text" name="name" id="name" class="form-control" placeholder="Full name" required>

                                    <label for="name">Nom</label>
                                </div>

                                <div class="form-floating my-4">
                                    <input type="email" name="email" id="email" pattern="[^ @]*@[^ @]*" class="form-control" placeholder="Email address" required>

                                    <label for="email">Adresse mail</label>
                                </div>
                                
                                <div class="form-floating my-4">
                                    <input type="subject" name="subject" id="subject"class="form-control" placeholder="Subject" required>

                                    <label for="subject">Sujet</label>
                                </div>

                                <div class="form-floating mb-4">
                                    <textarea id="message" name="message" class="form-control" placeholder="Leave a comment here" required style="height: 160px"></textarea>

                                    <label for="message">Contenu</label>
                                </div>

                                <div class="col-lg-5 col-6">
                                    <button type="submit" class="form-control">Envoyer</button>
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-6 col-12 mt-5 ms-auto">
                            <div class="row">
                                <div class="col-6 border-end contact-info">
                                    <h6 class="mb-3">Notre <span>mail</span></h6>

                                    <a href="mailto:contacter.jac@gmail.com" class="custom-link">
                                        contacter.jac@gmail.com
                                        <i class="bi-arrow-right ms-2"></i>
                                    </a>
                                </div>

                                <div class="col-6 contact-info">
                                	<h6 class="mb-3">Notre numéro</h6>

                                    <a href="tel:+242056240568" class="custom-link">
                                        +242 05 624 05 68
                                        <i class="bi-arrow-right ms-2"></i>
                                    </a>
                                </div>

                                <div class="col-6 border-top border-end contact-info">
                                    <h6 class="mb-3">Notre bureau</h6>

                                    <p class="text-muted">Brazzaville, Congo</p>
                                </div>

                                <div class="col-6 border-top contact-info">
                                    <h6 class="mb-3">Nos réseaux sociaux</h6>

                                    <ul class="social-icon">

                                    <li><a href="https://www.linkedin.com/company/jac-cg/" class="social-icon-link bi-linkedin"></a></li>

                                    <li><a href="https://wa.me/+242056240568" class="social-icon-link bi-telephone"></a></li>

                                    <li><a href="https://instagram.com/jac.cg_" class="social-icon-link bi-instagram"></a></li>

                                    <li><a href="https://www.facebook.com/profile.php?id=61556558525718" class="social-icon-link bi-facebook"></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </main>

        <?php require('./ressources/code/html/footer.html'); ?>

        <?php require('./ressources/code/html/js.html'); ?>

    </body>
</html>