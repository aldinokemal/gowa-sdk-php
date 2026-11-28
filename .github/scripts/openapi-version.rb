require "yaml"

spec = YAML.safe_load(File.read(ARGV.fetch(0)), aliases: true)
version = spec.fetch("info").fetch("version")
unless version.is_a?(String) && version.match?(/\A(?:0|[1-9][0-9]*)\.(?:0|[1-9][0-9]*)\.(?:0|[1-9][0-9]*)\z/)
  abort "Expected a stable semver in OpenAPI info.version (for example, 9.7.0)"
end

puts version
