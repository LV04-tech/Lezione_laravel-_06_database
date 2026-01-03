<x-layout>
    
    
    <header class="header">
        <div class="container h-100">
            <div class="row justify-content-center h-100">
                <div class="col-12 col-md-6 d-flex justify-content-center align-items-center">
                    <h1 class="text-center">Homepage</h1>
                </div>
            </div>
        </div>
    </header>
    
    <div class="container ">
        <div class="row mt-5  justify-content-center">
            <div class="col-12 col-md-6 justify-content-center">
                <form class="rounded-4 shadow bg-secondary-subtle p-3" action="{{route('product.store')}}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome del prodotto</label>
                        <input name="name" type="text" class="form-control" id="name">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descrizione del prodotto</label>
                        <textarea name="desription"  class="form-control" id="description" cols="30" rows="10"></textarea> 
                    <div class="mb-3 col-8">
                        <label for="price" class="form-label">Prezzo</label>
                        <div class="d-flex">
                            <input name="price" type="text" class="form-control me-3" id="price"><span>€</span>

                        </div>
                    </div>  
                    </div> 
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
    
</x-layout>