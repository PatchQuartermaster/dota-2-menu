# frozen_string_literal: true

module Dota
  BUILD = 'qc45-06d801'
  SCORES = { "core" => 6, "utils" => 6, "misc" => 1 }.freeze

  def self.hot
    SCORES.select { |_key, value| value >= 6 }.keys.sort
  end
end

puts Dota::BUILD if $PROGRAM_NAME == __FILE__
# a5bg-96b2
