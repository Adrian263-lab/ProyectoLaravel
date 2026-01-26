
    <h2>Registrarse</h2>

    <form action="{{ route('contactos.store') }}" method="POST">
        @csrf

            <label >Nombre</label>
            <input type="text" name="nombre" class="form-control" id="nombre" >
  
        
            <label >email</label>
            <input type="text" name="email" class="form-control" id="nick">
      

        <button type="submit" >Crear Usuario</button>
        
    </form>

