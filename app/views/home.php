<h2>Usuarios</h2>

<ul>
    <?php foreach ($lista as $list): ?>
        <li><?php echo $list['nome']?> | <a href="/user/<?php echo $list['id']?>">Destalhes</a></li>
    <?php endforeach; ?>
</ul>

</table>