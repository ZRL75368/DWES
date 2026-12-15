<¿php

class libro{
    public function __construct(
        private $titulo,
        private $autor,
        private $paginas,
        private $fechaPublicacion
    )

    public function getTitulo(){
        return $this->titulo;
    }
    public function getAutor(){
        return $this->autor;
    }
    public function getPaginas(){
        return $this->paginas;
    }
    public function getFechaPublicacion(){
        return $this->fechaPublicacion;
    }

    public function setTitulo(string $titulo){
        $this->titulo = $titulo;
    }
    public function setAutor(string $autor){
        $this->autor = $autor;
    }
    public function setPaginas(int $paginas){
        $this->paginas = $paginas;
    }
    public function setFechaPublicacion(string $fechaPublicacion){
        $this->titulo = $fechaPublicacion;
    }

    public function esLargo(): bool{
        return $this->pagins >= 300;
    }


}