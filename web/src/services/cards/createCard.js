/* ---------------------------------
 * Função que faz uma requisição e
 * cria um card dentro do board.
 * ---------------------------------
 *
 */

import api from "@/services/api";

const createCard = async (payload) => {
  try {
    const response = await api.post("cards/create", payload);
    const data = response.data;

    if (data.status == 201) {
      return data;
    }

  } catch (error) {
    return {
      status: error.statusCode,
      message: error.message
    };
  }
}

export { createCard };
