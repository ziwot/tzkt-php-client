.PHONY: build
build:
	@mkdir -p build
	@cp README.md build/README.md
	@rm -rf ./src/Api ./src/Model ./docs ./tests/Api ./tests/Model
	@rm -f ./src/ApiException.php ./src/Configuration.php ./src/HeaderSelector.php ./src/ObjectSerializer.php
	@openapi-generator-cli generate -c config.yaml --global-property apiTests=false,modelTests=false
	@rm -rf ./tests/Api ./tests/Model
	@mv README.md TZKT.md
	@mv build/README.md README.md
	@sed -i 's/TYPE_CONTRACT\/BALANCE_TOO_LOW/TYPE_CONTRACT_BALANCE_TOO_LOW/g' ./src/Model/OperationError.php
	@sed -i 's/TYPE_CONTRACT\/MANAGER\/UNREGISTERED_DELEGATE/TYPE_CONTRACT_MANAGER_UNREGISTERED_DELEGATE/g' ./src/Model/OperationError.php
	@sed -i 's/TYPE_CONTRACT\/NON_EXISTING_CONTRACT/TYPE_CONTRACT_NON_EXISTING_CONTRACT/g' ./src/Model/OperationError.php
	@sed -i 's/TYPE_ERROR\/ID/TYPE_ERROR_ID/g' ./src/Model/OperationError.php
