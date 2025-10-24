<?php

namespace App\Component;

use App\Cells\ActionsCell;

class Table implements HtmlComponent
{
    private string $template;
    private ?array $data=null;
    private array $thead;
    private array $tbody;
    /**
     * @var array<\App\Component\AbstractCellTable> | null
     */
    private ?array $customCell=null;
    private ?array $columns=null;
    private bool $withActions = false;
    private string $identityId;

    public function __construct()
    {
        $this->template = "dashboard/table";
    }

    public function addCustomCell(CustomCellTable $cellTable)
    {
        $this->customCell[] = $cellTable;
        return $this;
    }

    public function setData(?array $data)
    {
        $this->data = $data;
        return $this;
    }

    public function setColumns(array $columns)
    {
        $this->columns = $columns;
        return $this;
    }

    public function withActionButtons(string $identityId)
    {
        $this->withActions = true;
        $this->identityId  = $identityId;

        return $this;
    }

    public function build()
    {
        foreach ($this->columns as $th){
            $this->thead[] = "<th>{$th}</th>";
        }

        // untuk thead jika menggunakan actions
        if ($this->withActions) {
            $this->thead[] = "<th></th>";
        }


        $cell = new ActionsCell();

        // pembuatan tbody
        // hasil tbody
        // tbody = [
        //              [<td>y</td>,<td>x</td>]
        //         ]
        foreach ($this->data as $row) {
            // list td pada satu baris
            $tds = [];


            // membuat td apabila ada custom cell maka kita gunakan
            foreach ($this->columns as $key => $label) {
                $value = $row[$key] ?? '';

                $customRendered = false;


                if (!empty($this->customCell)) {

                    foreach ($this->customCell as $customCell) {

                        // pastikan td saat ini sesuai dengan field custom cell
                        if ($customCell->getFieldName() === $key) {

                            // Ganti isi td dengan hasil render custom cell
                            $tds[] = "<td>" . $customCell->render($row) . "</td>";

                            $customRendered = true;
                            break;
                        }
                    }

                }

                // apabila tidak di custom maka biasa saja
                if (!$customRendered) {
                    $tds[] = "<td>{$value}</td>";
                }
            }

            // apabila dengan actions maka tambahkan di akhir td
            if ($this->withActions){
                $currentId = $row[$this->identityId];

                $tds[] = "<td>{$cell->getCellAsString($currentId)}</td>";
            }

            $this->tbody[] = $tds; // kumpulan td dimasukkan ke tr array
        }

    }

    public function getThead(): array
    {
        return $this->thead;
    }

    public function getTbody(): array
    {
        return $this->tbody;
    }

    public function getData(): ?array
    {
        return $this->data;
    }

    public function render(): string
    {
        return strval(view($this->template,['table'=>$this]));
    }
}