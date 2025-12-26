<h1>Eliminar Curso</h1>
<p>¿Seguro que deseas eliminar el curso: <strong><?= esc($course['name']); ?></strong>?</p>
<form method="post" action="/courses/delete/<?= esc($course['id']); ?>">
    <button type="submit">Sí, eliminar</button>
    <a href="/courses">Cancelar</a>
</form>
