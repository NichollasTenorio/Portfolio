<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Dashboard Admin</title>
    <meta name="robots" content="noindex, nofollow">
</head>
<body>
    <div class="row">
        <div class="col-12 top-bar"></div>
    </div>

    <!-- SIDEBAR -->
    <div class="d-flex flex-column lg:flex-row gap-3 lg:gap-4 p-3 md:p-4 app">

        <aside class="side d-flex flex-column" data-bs-theme="light">
            <h5 class="mb-1 px-2"><span class="grad">Painel</span></h5>
            <hr class="rule-grad my-3">
            <nav class="nav nav-pills lg:flex-column gap-1">
                <a class="nav-link" href="#inicio"><span>Início</span></a>
                <a class="nav-link" href="#novo-projeto"><span>Novo projeto</span></a>
                <a class="nav-link" href="#projetos"><span>Editar projetos</span></a>
                <a class="nav-link" href="#sobre"><span>Sobre mim</span></a>
            </nav>
        </aside>

        <main class="conteudo flex-grow-1 d-flex flex-column">
            <div class="painel flex-grow-1" data-bs-theme="light">

                <section class="view" id="inicio">
                    <h1 class="h3 mb-3">Visão <span class="grad">geral</span></h1>
                    <hr class="rule-grad">
                    <div class="row g-3">
                        <div class="sm:col-6"><div class="card-soft p-4 h-100">
                            <small class="muted">Acessos no mês</small>
                            <div class="stat grad">1.284</div>
                        </div></div>
                        <div class="sm:col-6"><div class="card-soft p-4 h-100">
                            <small class="muted">Projetos no portfólio</small>
                            <div class="stat grad">3</div>
                        </div></div>
                    </div>
                </section>

                <section class="view" id="novo-projeto">
                    <h1 class="h3 mb-3">Novo <span class="grad">projeto</span></h1>
                    <hr class="rule-grad">
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label" for="nome">Nome</label>
                            <input id="nome" name="nome" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="descricao">Descrição</label>
                            <textarea id="descricao" name="descricao" rows="4" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="imagem">Imagem</label>
                            <input id="imagem" name="imagem" type="file" accept="image/*" class="form-control">
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="url">URL do projeto</label>
                            <input id="url" name="url" type="url" class="form-control" placeholder="https://">
                        </div>
                        <button class="btn btn-grad rounded-pill px-4">Adicionar projeto</button>
                    </form>
                </section>

                <section class="view" id="projetos">
                    <h1 class="h3 mb-3">Editar <span class="grad">projetos</span></h1>
                    <hr class="rule-grad">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th></th><th>Nome</th><th class="text-end">Ação</th></tr></thead>
                            <tbody>
                                <tr><td class="col-img"><div class="thumb"></div></td><td>Drone Dedicado a Focos de Água Parada</td><td class="text-end"><a class="btn btn-sm btn-edit rounded-pill" href="#editar-projeto">Editar</a></td></tr>

                                <tr><td class="col-img"><div class="thumb"></div></td><td>Teko</td><td class="text-end"><a class="btn btn-sm btn-edit rounded-pill" href="#editar-projeto">Editar</a></td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="view" id="editar-projeto">
                    <h1 class="h3 mb-3">Editar <span class="grad">projeto</span></h1>
                    <hr class="rule-grad">
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label" for="e-nome">Nome</label>
                            <input id="e-nome" name="nome" class="form-control" value="Drone Dedicado a Focos de Água Parada" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="e-descricao">Descrição</label>
                            <textarea id="e-descricao" name="descricao" rows="4" class="form-control">Projeto apresentado na FETEPS</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="e-imagem">Imagem</label>
                            <input id="e-imagem" name="imagem" type="file" accept="image/*" class="form-control">
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="e-url">URL do projeto</label>
                            <input id="e-url" name="url" type="url" class="form-control" value="https://github.com/">
                        </div>
                        <button class="btn btn-grad rounded-pill px-4">Salvar alterações</button>
                        <a class="btn btn-edit rounded-pill px-4" href="#projetos">Voltar</a>
                    </form>
                </section>

                <section class="view" id="sobre">
                    <h1 class="h3 mb-3">Sobre <span class="grad">mim</span></h1>
                    <hr class="rule-grad">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label" for="titulo">Título da página inicial</label>
                            <input id="titulo" name="titulo" class="form-control" value="Olá, Sou Nichollas Tenório">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="subtitulo">Subtítulo</label>
                            <input id="subtitulo" name="subtitulo" class="form-control" value="Sou um jovem desenvolvedor full-stack com foco em sistemas embarcados.">
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="texto">Texto do “Sobre mim”</label>
                            <textarea id="texto" name="texto" rows="8" class="form-control"></textarea>
                        </div>
                        <button class="btn btn-grad rounded-pill px-4">Salvar alterações</button>
                    </form>
                </section>

            </div>
        </main>
    </div>
</body>
</html>
