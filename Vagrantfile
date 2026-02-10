Vagrant.configure("2") do |config|
  # Utilitzem Debian 12 (Bookworm) com demanen els requisits del projecte
  config.vm.box = "debian/bookworm64"

  # Nom de la màquina
  config.vm.hostname = "empresa-g9-vm"

  # Configuració de xarxa
  # Accés via https://192.168.56.10 o localhost:8443
  config.vm.network "forwarded_port", guest: 80, host: 8080
  config.vm.network "forwarded_port", guest: 443, host: 8443
  config.vm.network "private_network", ip: "192.168.56.10"

  # Compartir la carpeta del projecte
  config.vm.synced_folder ".", "/vagrant"

  # Provisió: Instal·lació de Docker i Docker Compose
  config.vm.provision "shell", inline: <<-SHELL
    export DEBIAN_FRONTEND=noninteractive
    
    # Actualitzar repositoris
    apt-get update
    apt-get install -y ca-certificates curl gnupg lsb-release

    # Afegir clau oficial de Docker
    mkdir -p /etc/apt/keyrings
    curl -fsSL https://download.docker.com/linux/debian/gpg | gpg --dearmor -o /etc/apt/keyrings/docker.gpg

    # Configurar el repositori de Docker
    echo \
      "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/debian \
      $(lsb_release -cs) stable" | tee /etc/apt/sources.list.d/docker.list > /dev/null

    # Instal·lar Docker
    apt-get update
    apt-get install -y docker-ce docker-ce-cli containerd.io docker-compose-plugin

    # Afegir l'usuari vagrant al grup docker
    usermod -aG docker vagrant

    # Instal·lar docker-compose (v2)
    # En Debian 12 el plugin de docker-compose s'invoca com 'docker compose'
    
    # Aixecar el projecte automàticament
    cd /vagrant
    docker compose up -d

    echo "--------------------------------------------------"
    echo " Servidor a punt! "
    echo " Accediu a: https://192.168.56.10 o https://localhost:8443 "
    echo "--------------------------------------------------"
  SHELL

  # Configuració de recursos de la VM
  config.vm.provider "virtualbox" do |vb|
    vb.memory = "2048"
    vb.cpus = 2
    vb.name = "Empresa_G9_VM"
  end
end
