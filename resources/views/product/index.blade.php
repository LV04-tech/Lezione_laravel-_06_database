<x-layout>
  
  
  
  
  <header class="header">
    <div class="container h-100">
      <div class="row justify-content-center h-100">
        <div class="col-12 col-md-6 d-flex justify-content-center align-items-center">
          <h1 class="text-center">i miei prodotti</h1>
        </div>
      </div>
    </div>
  </header>
  
  
  <div class="container">
    <div class="row">
      @foreach ($products as $product)
      <div class="col-12 col-md-4">
        <div class="card" style="width: 18rem;">
          <div class="card-body">
            <h5 class="card-title">Card title</h5>
            <h6 class="card-subtitle mb-2 text-body-secondary">Card subtitle</h6>
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
            <a href="#" class="card-link">Card link</a>
            <a href="#" class="card-link">Another link</a>
          </div>
        </div>  
      </div>
    </div>
    @endforeach
  </div>
  
</x-layout>