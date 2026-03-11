<h1>Agenda de Contactos</h1>

<a href="index.php?action=create">Nuevo contacto</a>

<table border="1">

<tr>
<th>Nombre</th>
<th>Email</th>
<th>Teléfono</th>
<th>Acciones</th>
</tr>

<?php while($c=$contacts->fetch_object()): ?>

<tr>

<td><?=$c->name?></td>
<td><?=$c->email?></td>
<td><?=$c->phone?></td>

<td>

<a href="index.php?action=edit&id=<?=$c->id?>">Editar</a>

<a href="index.php?action=delete&id=<?=$c->id?>">Borrar</a>

</td>

</tr>

<?php endwhile; ?>

</table>