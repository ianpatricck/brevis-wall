/* ---------------------------------
 * Função que faz uma requisição e
 * cria um board.
 * ---------------------------------
 *
 */

import api from "@/services/api";

const createBoard = async (payload) => {
  try {
    const response = await api.post("boards/create", payload);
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

export { createBoard };
