<?php
// FULL NAME: EBENEZER QUAYE LARYEA
// STUDENT ID: 22477893
// QUESTION 4
declare(strict_types= 1);
interface Exportable{

public function export(array $row): string;
public function getFileExtension(): string;



}
