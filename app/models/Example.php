<?php

function exampleNotes(): array
{
    return query('SELECT text FROM example_notes')->fetchAll();
}
