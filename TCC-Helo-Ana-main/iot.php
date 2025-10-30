<?php
// Configurações do site
$site_config = [
    'title' => 'Sensor IoT - PositiveSense',
    'description' => 'Conheça o sensor de som com tecnologia IoT desenvolvido para ambientes educacionais inclusivos',
    'year' => date('Y')
];

// Dados da navegação
$nav_items = [
    ['url' => 'inicial.php', 'label' => 'Início'],
    ['url' => 'sobre.php', 'label' => 'Sobre'],
    ['url' => 'trabalho.php', 'label' => 'Nosso trabalho'],
    ['url' => 'login.php', 'label' => 'Conta']
];

// Características do sensor
$caracteristicas = [
    [
        'icon' => 'fas fa-microchip',
        'title' => 'Tecnologia Arduino',
        'description' => 'Desenvolvido com plataforma Arduino para captura precisa dos níveis sonoros em tempo real.'
    ],
    [
        'icon' => 'fas fa-wifi',
        'title' => 'Conexão IoT',
        'description' => 'Sistema conectado que envia dados instantaneamente para o aplicativo através de internet.'
    ],
    [
        'icon' => 'fas fa-clock',
        'title' => 'Monitoramento Contínuo',
        'description' => 'Registro constante dos níveis de ruído durante todo o período escolar.'
    ],
    [
        'icon' => 'fas fa-chart-line',
        'title' => 'Histórico de Dados',
        'description' => 'Armazenamento completo das medições para análise e identificação de padrões.'
    ]
];

// Como funciona
$funcionamento = [
    [
        'icon' => 'fas fa-microphone',
        'titulo' => 'Captação de Som',
        'descricao' => 'O sensor de som detecta continuamente os níveis de ruído no ambiente da sala de aula, medindo a intensidade em decibéis (dB).'
    ],
    [
        'icon' => 'fas fa-microchip',
        'titulo' => 'Processamento de Dados',
        'descricao' => 'O Arduino processa as informações captadas e as converte em dados digitais que podem ser transmitidos e analisados.'
    ],
    [
        'icon' => 'fas fa-wifi',
        'titulo' => 'Transmissão IoT',
        'descricao' => 'Os dados são enviados em tempo real através de conexão wireless para o aplicativo mobile e plataforma web.'
    ],
    [
        'icon' => 'fas fa-bell',
        'titulo' => 'Visualização e Alertas',
        'descricao' => 'Professores e responsáveis recebem notificações quando os níveis de ruído ultrapassam limites seguros para estudantes com TEA.'
    ]
];

// Benefícios
$beneficios = [
    [
        'icon' => 'fas fa-user-shield',
        'title' => 'Proteção Sensorial',
        'description' => 'Evita sobrecarga sensorial em estudantes com TEA através do monitoramento preventivo.'
    ],
    [
        'icon' => 'fas fa-graduation-cap',
        'title' => 'Ambiente Favorável',
        'description' => 'Promove condições ideais de aprendizado com controle adequado do ruído ambiente.'
    ],
    [
        'icon' => 'fas fa-chart-bar',
        'title' => 'Dados Precisos',
        'description' => 'Fornece métricas concretas para tomada de decisões pedagógicas baseadas em evidências.'
    ],
    [
        'icon' => 'fas fa-users',
        'title' => 'Inclusão Real',
        'description' => 'Contribui ativamente para criar ambientes mais acolhedores e inclusivos nas escolas.'
    ]
];

// Dados do footer
$footer_links = [
    'Início' => [
        ['label' => 'Home', 'url' => 'inicial.php']
    ],
    'Sobre nós' => [
        ['label' => 'Nossos serviços', 'url' => 'sobre.php']
    ],
    'Suporte' => [
        ['label' => 'Telefones', 'url' => '#'],
        ['label' => 'Chat', 'url' => '#']
    ]
];

$social_media = [
    ['icon' => 'img/whatsapp.png', 'url' => '#', 'title' => 'WhatsApp'],
    ['icon' => 'img/email.png', 'url' => '#', 'title' => 'Email'],
    ['icon' => 'img/spotify.png', 'url' => '#', 'title' => 'Spotify']
];

require_once __DIR__ . '/partials.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($site_config['description']); ?>">
    <title><?php echo htmlspecialchars($site_config['title']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php render_header($nav_items); ?>

    <!-- Hero Section -->
    <section class="trabalho-hero">
        <div class="container">
            <div class="trabalho-hero-content">
                <h1>Sensor de Som IoT</h1>
                <p>Tecnologia assistiva para monitoramento de ruído em ambientes educacionais</p>
            </div>
        </div>
    </section>

    <!-- Protótipo Section -->
    <section class="projetos-section">
        <div class="container">
            <div class="section-header">
                <h2>O Protótipo</h2>
                <p>Conheça o decibelímetro com Arduino desenvolvido pela equipe PositiveSense</p>
            </div>

            <div class="projeto-destaque">
                <div class="projeto-imagem">
    
                    <div class="projeto-badge">
                        <i class="fas fa-microchip"></i> Tecnologia Arduino
                    </div>
                </div>
                <div class="projeto-info">
                    <h3>Decibelímetro com Arduino</h3>
                    <p>
                        Nosso sensor de som é um dispositivo desenvolvido com tecnologia Arduino capaz de 
                        detectar e medir os níveis de ruído em tempo real. O display LCD integrado mostra 
                        instantaneamente a intensidade sonora em decibéis (dB), permitindo monitoramento 
                        visual direto no ambiente.
                    </p>
                    <p>
                        O sistema registra continuamente os dados e os transmite via conexão IoT para 
                        um aplicativo mobile, onde professores e responsáveis podem acompanhar o histórico 
                        completo das medições e receber alertas quando os níveis ultrapassam limites seguros 
                        para estudantes com TEA.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Características -->
    <section class="app-features" style="background: #f7fafc;">
        <div class="container">
            <div class="section-header">
                <h2>Características Técnicas</h2>
                <p>Tecnologia desenvolvida especialmente para ambientes educacionais</p>
            </div>
            <div class="features-grid">
                <?php foreach ($caracteristicas as $caracteristica): ?>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="<?php echo htmlspecialchars($caracteristica['icon']); ?>"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($caracteristica['title']); ?></h3>
                        <p><?php echo htmlspecialchars($caracteristica['description']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Como Funciona -->
    <section class="app-features">
        <div class="container">
            <div class="section-header">
                <h2>Como Funciona</h2>
                <p>Do sensor até o aplicativo: entenda o processo completo</p>
            </div>
            
            <div class="features-grid">
                <?php foreach ($funcionamento as $passo): ?>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="<?php echo htmlspecialchars($passo['icon']); ?>"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($passo['titulo']); ?></h3>
                        <p><?php echo htmlspecialchars($passo['descricao']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Benefícios -->
    <section class="projetos-section" style="background: #f7fafc;">
        <div class="container">
            <div class="section-header">
                <h2>Benefícios do Sistema</h2>
                <p>Como o sensor contribui para a inclusão escolar</p>
            </div>
            <div class="projetos-grid">
                <?php foreach ($beneficios as $beneficio): ?>
                    <div class="projeto-card">
                        <div class="projeto-icon">
                            <i class="<?php echo htmlspecialchars($beneficio['icon']); ?>"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($beneficio['title']); ?></h3>
                        <p><?php echo htmlspecialchars($beneficio['description']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- App Announcement Section -->
    <section class="app-announcement">
        <div class="container">
            <div class="app-announcement-grid">
                <div class="app-content">
                    <span class="app-badge">Em Breve</span>
                    <h2>Conheça o PositiveSense App</h2>
                    <p class="app-subtitle">O aplicativo que conecta você ao sensor de som em tempo real</p>
                    
                    <div class="app-description">
                        <p>
                            Estamos desenvolvendo um aplicativo mobile completo que permitirá o monitoramento 
                            e controle total do sensor de som diretamente do seu smartphone. Com uma interface 
                            intuitiva e recursos avançados, você terá todas as ferramentas necessárias para 
                            criar um ambiente ideal de aprendizado.
                        </p>
                    </div>

                    <div class="app-stats">
                        <div class="stat-item">
                            <i class="fas fa-download"></i>
                            <div>
                                <strong>Em breve</strong>
                                <span>Disponível para iOS e Android</span>
                            </div>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-star"></i>
                            <div>
                                <strong>Gratuito</strong>
                                <span>100% gratuito para todos os usuários</span>
                            </div>
                        </div>
                    </div>

                    <div class="app-stores">
                        <a href="#" class="store-btn disabled">
                            <i class="fab fa-apple"></i>
                            <div>
                                <span>Em breve na</span>
                                <strong>App Store</strong>
                            </div>
                        </a>
                        <a href="#" class="store-btn disabled">
                            <i class="fab fa-google-play"></i>
                            <div>
                                <span>Em breve no</span>
                                <strong>Google Play</strong>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="app-preview">
                    <div class="app-mockup">
                        <div class="phone-frame">
                            <div class="phone-screen">
                                <div class="app-interface">
                                    <div class="app-header-demo">
                                        <i class="fas fa-bars"></i>
                                        <span>PositiveSense</span>
                                        <i class="fas fa-bell"></i>
                                    </div>
                                    <div class="app-main-demo">
                                        <div class="sound-meter">
                                            <div class="meter-circle">
                                                <i class="fas fa-volume-up"></i>
                                                <span class="meter-value">42<small>dB</small></span>
                                            </div>
                                            <p class="meter-status">Ambiente Calmo</p>
                                        </div>
                                        <div class="quick-actions">
                                            <button class="action-btn-demo"><i class="fas fa-chart-bar"></i> Estatísticas</button>
                                            <button class="action-btn-demo"><i class="fas fa-cog"></i> Configurar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="floating-icon icon-1">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div class="floating-icon icon-2">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="floating-icon icon-3">
                            <i class="fas fa-cog"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Tecnologia a favor da inclusão</h2>
                <p>
                    O sensor de som PositiveSense representa um avanço significativo na criação de 
                    ambientes educacionais verdadeiramente inclusivos, oferecendo dados concretos 
                    para garantir o bem-estar de todos os estudantes.
                </p>
                <a href="sobre.php" class="btn-primary">Saiba mais sobre o projeto</a>
            </div>
        </div>
    </section>

    <?php render_footer($footer_links, $social_media, $site_config['year']); ?>

    <script src="js/main.js"></script>
</body>
</html>