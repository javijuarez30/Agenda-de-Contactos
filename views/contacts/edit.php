<h1>Editar contacto</h1>

<form action="index.php?action=update" method="POST">

<input type="hidden" name="id" value="<?=$contact->id?>">

Nombre
<input type="text" name="name" value="<?=$contact->name?>" required>

Email
<input type="email" name="email" value="<?=$contact->email?>" required>

Teléfono
<input type="text" name="phone" value="<?=$contact->phone?>" required>

<button type="submit">Actualizar</button>

</form>