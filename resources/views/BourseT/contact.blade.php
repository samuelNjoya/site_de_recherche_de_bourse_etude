@extends('BourseT.menu.headerFooter')
@section('contenu')

 <!-- vide --> <div class="vide"></div>
  <!-- contact-font -->
  <section id="contact">
    <div class="container">
        <h1>contact</h1>
        <p>Vous souhaitez nous joindre ? Nous sommes à votre disposition. </p>
        <p>contactez nous </p>
    </div>
</section>



<!-- contactez nous et envoyez nous un commentaire -->
<div class="container my-5">
    <h1 class="text-dark my-4">contactez nous ou envoyez nous un commentaire</h1>
    <div class="row ">
         <!-- image à coté du formulaire de commentaire -->
        <div class="img-contact col-lg-6 col-md-6 col-sm-12">
           <img src="../ASSETS/img_projet/img9.png" alt="" class="w-100 h-100">
        </div>

         <!-- formulaire de commentaire -->
        <div class="col-lg-6 col-md-6 col-sm-12">
            <h2 class="text-dark text-center">Envoyez un message</h2>
            <form action="{{ route('commentaires.store') }}" method="POST" class="my-3">
                @csrf
                <label for="" class="form-label">Nom<span class="text-primary">*</span></label>
                <div class="input-group mb-3">
                   <span class="input-group-text">
                     <i class="fa fa-user"></i>
                   </span>
                    <input type="text" class="form-control" placeholder="votre nom" name ="name" required>
                </div>
                <label for="" class="form-label ">Email <span class="text-primary">*</span></label>
                <div class="input-group mb-3">
                  <span class="input-group-text">
                    <i class="fa fa-envelope"> </i>
                  </span>
                  <input type="email" class="form-control" placeholder="e.g : samuelnjoya08gmail.com" name ="email" required>
                </div>

               <div class="form-floating mt-3 mb-3">
                 <textarea id="msg" class="form-control" style="height: 140px;" name ="libellecmt" required></textarea>
                 <label for="msg">entrer votre commentaire</label>
               </div>
               <div class="text-center">
                 <button type="submit" class="btn-model w-100 fw-bold" name="submit" >Envoyez</button>
               </div>
             </form>
        </div>
    </div>
</div>



<div class="barniere-avant-footer  p-5">
    <h1 class="text-white mb-5">commencez par une consultation <br> gratuite</h1>
    <div class="barre-verte "></div>
    <p class="text-white my-3">
        Si nous comprenons ce dont vous avez besoin, nous serons en mesure de vous
        proposer des options. <br> Puis vous aider à atteindre vos objectifs.
    </p>
    {{-- <a href="{{ route('login') }}" class="btn-model text-decoration-none">s'incrire</a> --}}
</div>

@endsection

{{-- <form action="" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nom">
    <input type="email" name="email" placeholder="Email">
    <textarea name="libellecmt" placeholder="Commentaire"></textarea>
    <button type="submit">Envoyer</button>
</form> --}}
