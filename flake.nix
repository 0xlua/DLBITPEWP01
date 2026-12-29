{
  description = "Example flake with a devShell";

  inputs.nixpkgs.url = "github:nixos/nixpkgs/nixos-unstable";

  outputs = {
    self,
    nixpkgs,
  }: let
    system = "x86_64-linux";
    pkgs = import nixpkgs {
      inherit system;
      config.allowUnfree = true;
    };
  in {
    devShells.x86_64-linux.default = pkgs.mkShell {
      buildInputs = with pkgs; [
        php
        php.packages.composer
        intelephense
      ];
      shellHook = ''
        echo "Welcome to the devShell!"
      '';
    };
  };
}
