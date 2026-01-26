<div>
    @if(contactos->isEmpty())
        <p>No hay contactos disponibles</p>
    @else
        @foreach($contactos as $contacto)
        <p>({$contacto->nombre})-{{$contacto->email}}-{{$contacto->telefono}}</p>
    @endif
</div>